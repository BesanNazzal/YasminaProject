<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\User;
use App\Models\Policy;
use Illuminate\Support\Facades\Http;
use Laravel\Sanctum\Sanctum;

class Test extends TestCase
{
    /**
     * A basic feature test example.
     */
     use RefreshDatabase;
     public function setUpTest(): void
    {
        parent::setUpTest();

        config([
            'services.yasmina.base_url' => 'https://yasmina.test',
            'services.yasmina.client_id' => 'test-client',
            'services.yasmina.client_secret' => 'test-secret',
            'services.yasmina.frontend_url' => 'http://localhost:5173',
        ]);

        Http::preventStrayRequests();
    }
    public function priceData($name, $price)
{
    return [
        'name' => $name,
        'name_ar' => $name,
        'logo' => 'https://yasmina.test/logo.png',
        'benefits' => ['fires', 'theft'],
        'deductible_percentage' => 2.5,
        'minimum_deductible' => 2500,
        'price' => $price,
    ];
}
public function policyData()
{
    return [
        'insuranceProvider' => 'medgulf',

        'personalDetails' => [
            'name' => 'Test Customer',
            'nameAr' => 'عميل تجريبي',
            'gender' => 'M',
            'email' => 'customer@example.com',
            'phoneNumber' => '+966500000000',
            'birthdate' => '1995-01-01',
            'nationality' => 'SA',
            'nationalityID' => '1000000000',
        ],

        'buildingDetails' => [
            'buildingAge' => 20,
            'buildingType' => 'villa',
            'apartmentSize' => 200,
        ],

        'address' => [
            'streetName' => 'Test Street',
            'buildingNumber' => '7866',
            'districtName' => 'Al Arid',
            'cityName' => 'Riyadh',
            'additionalNumber' => '2641',
            'zipCode' => '13342',
            'unitNumber' => '1',
        ],

        'propertyCost' => 500000,
        'contentsCost' => 100000,
        'iban' => 'SA0380000000608010167519',
        'startDate' => now()->addDays(2)->toDateString(),
        'has_agreed_to_terms_and_conditions' => true,
    ];
}
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }
    public function test_token_is_cached()
{
    $agent = User::factory()->create([
        'role' => 'agent',
    ]);

    Sanctum::actingAs($agent);

    Http::fake([
        '*/oauth/token' => Http::response([
            'access_token' => 'test-token',
            'expires_in' => 3600,
        ], 200),

        '*/property/prices*' => Http::response([
            'medgulf' => $this->priceData('Medgulf', 500),
        ], 200),
    ]);

    $this->getJson('/api/prices?propertyCost=500000')
        ->assertOk();

    $this->getJson('/api/prices?propertyCost=500000')
        ->assertOk();

    Http::assertSentCount(3);

    $tokenRequests = Http::recorded(function ($request, $response) {
        return str_ends_with($request->url(), '/oauth/token');
    });

    $this->assertCount(1, $tokenRequests);
}
public function test_prices_are_sorted_from_cheapest()
{
    $agent = User::factory()->create([
        'role' => 'agent',
    ]);

    Sanctum::actingAs($agent);

    Http::fake([
        '*/oauth/token' => Http::response([
            'access_token' => 'test-token',
            'expires_in' => 3600,
        ], 200),

        '*/property/prices*' => Http::response([
            'medgulf' => $this->priceData('Medgulf', 500),
            'walaa' => $this->priceData('Walaa', 700),
            'takaful_alrajhi' => $this->priceData('Takaful Alrajhi', 300),
        ], 200),
    ]);

    $this->getJson('/api/prices?propertyCost=500000')
        ->assertOk()
        ->assertJsonPath('data.0.price', 300)
        ->assertJsonPath('data.1.price', 500)
        ->assertJsonPath('data.2.price', 700);
}
public function test_issuing_policy_saves_it_in_database()
{
    $agent = User::factory()->create([
        'role' => 'agent',
    ]);

    Sanctum::actingAs($agent);

    Http::fake([
        '*/oauth/token' => Http::response([
            'access_token' => 'test-token',
            'expires_in' => 3600,
        ], 200),

        '*/property/policies' => Http::response([
            'id' => 4059,
            'price' => 1117.8,
            'status' => 0,
            'payment_link' => 'https://yasmina.test/payment/4059',
            'policy_url' => null,
            'invoice_url' => null,
        ], 201),
    ]);

    $this->postJson('/api/policies', $this->policyData())
        ->assertStatus(201);

    $this->assertDatabaseHas('policies', [
        'user_id' => $agent->id,
        'yasminaPolicyID' => 4059,
        'price' => 1117.8,
        'paymentLink' => 'https://yasmina.test/payment/4059',
    ]);
}
public function test_yasmina_validation_errors_are_returned()
{
    $agent = User::factory()->create([
        'role' => 'agent',
    ]);

    Sanctum::actingAs($agent);

    Http::fake([
        '*/oauth/token' => Http::response([
            'access_token' => 'test-token',
            'expires_in' => 3600,
        ], 200),

        '*/property/policies' => Http::response([
            'message' => 'Validation failed.',
            'details' => [
                'iban' => [
                    'The IBAN is invalid.',
                ],
            ],
        ], 422),
    ]);

    $this->postJson('/api/policies', $this->policyData())
        ->assertStatus(422)
        ->assertJsonPath(
            'errors.iban.0',
            'The IBAN is invalid.'
        );

    $this->assertDatabaseCount('policies', 0);
}
public function test_yasmina_server_error_is_handled()
{
    $agent = User::factory()->create([
        'role' => 'agent',
    ]);

    Sanctum::actingAs($agent);

    Http::fake([
        '*/oauth/token' => Http::response([
            'access_token' => 'test-token',
            'expires_in' => 3600,
        ], 200),

        '*/property/prices*' => Http::response([
            'message' => 'Internal server error.',
        ], 500),
    ]);

    $this->getJson('/api/prices?propertyCost=500000')
        ->assertStatus(502)
        ->assertJsonPath(
            'message',
            'Request failed. Please try again.'
        )
        ->assertJsonStructure([
            'message',
            'errors',
        ])
        ->assertJsonMissingPath('trace')
        ->assertJsonMissingPath('exception');
}
public function test_guest_cannot_access_policies()
{
    Http::fake();

    $this->getJson('/api/policies')
        ->assertStatus(401);

    $this->getJson('/api/policies/1')
        ->assertStatus(401);

    $this->postJson('/api/policies', [])
        ->assertStatus(401);

    $this->postJson('/api/policies/1/refresh')
        ->assertStatus(401);

    $this->postJson('/api/policies/payment-results/4059')
        ->assertStatus(401);

    Http::assertNothingSent();
}
public function test_only_owner_and_manager_can_view_policy()
{
    $agentOne = User::factory()->create([
        'role' => 'agent',
    ]);

    $agentTwo = User::factory()->create([
        'role' => 'agent',
    ]);

    $manager = User::factory()->create([
        'role' => 'manager',
    ]);

    $data = $this->policyData();

    $policy = Policy::create([
        'user_id' => $agentOne->id,
        'yasminaPolicyID' => 4059,
        'customerName' => $data['personalDetails']['name'],
        'customerNationalityID' => $data['personalDetails']['nationalityID'],
        'personalDetails' => $data['personalDetails'],
        'buildingDetails' => $data['buildingDetails'],
        'address' => $data['address'],
        'insuranceProvider' => 'medgulf',
        'propertyCost' => 500000,
        'contentsCost' => 100000,
        'startDate' => $data['startDate'],
        'has_agreed_to_terms_and_conditions' => true,
        'price' => 1117.8,
        'status' => 0,
        'paymentLink' => 'https://yasmina.test/payment/4059',
    ]);

    Http::fake();

    // Owner
    Sanctum::actingAs($agentOne);

    $this->getJson('/api/policies/' . $policy->id)
        ->assertOk();

    // Another agent
    Sanctum::actingAs($agentTwo);

    $this->getJson('/api/policies/' . $policy->id)
        ->assertStatus(403);

    $this->postJson('/api/policies/' . $policy->id . '/refresh')
        ->assertStatus(403);

    // Manager
    Sanctum::actingAs($manager);

    $this->getJson('/api/policies/' . $policy->id)
        ->assertOk();

    Http::assertNothingSent();
}
public function test_only_manager_can_access_reports()
{
    $agent = User::factory()->create([
        'role' => 'agent',
    ]);

    $manager = User::factory()->create([
        'role' => 'manager',
    ]);

    Http::fake();

    Sanctum::actingAs($agent);

    $this->getJson('/api/reports')
        ->assertStatus(403);

    Sanctum::actingAs($manager);

    $this->getJson('/api/reports')
        ->assertOk()
        ->assertJsonPath('data.0.agentId', $agent->id)
        ->assertJsonPath('data.0.totalPolicies', 0)
        ->assertJsonPath('data.0.paidPolicies', 0);

    Http::assertNothingSent();
}
}
