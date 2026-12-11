<?php

namespace App\Services;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Str;
class YasminaService
{
    public function AccessToken()
    {
        $token = Cache::get('yasmina_token');
        if ($token) { return $token;
        }
        try {
            $response = Http::timeout(60)->post(
             config('services.yasmina.base_url') . '/oauth/token', [
            'grant_type' => 'client_credentials',
            'client_id' => config('services.yasmina.client_id'),
            'client_secret' => config('services.yasmina.client_secret'),]);
        } 
        catch (ConnectionException $e) {abort(503, 'Error in connection.');
        }
        if (!$response->successful()) {
            abort(502, 'Failed to get access token.');
        }
        $data = $response->json();
        Cache::put( 'yasmina_token',
            $data['access_token'],
            $data['expires_in']
        );
        return $data['access_token'];
    }
  public function request($method, $endpoint, $data = [])
{
    $url = config('services.yasmina.base_url') . $endpoint;

    try {
        $token = $this->AccessToken();

        $response = Http::withToken($token)
            ->acceptJson()
            ->timeout(30)
            ->$method($url, $data);

        if ($response->status() == 401) {

            Cache::forget('yasmina_token');

            $token = $this->AccessToken();

            $response = Http::withToken($token)
                ->acceptJson()
                ->timeout(30)
                ->$method($url, $data);
        }

    } catch (ConnectionException $e) {

        abort(503, 'Error in connection.');
    }

  if ($response->status() == 422) {

    $errors = $response->json('details')
        ?? $response->json('errors')
        ?? ['general' => ['Invalid data.']];

    $formattedErrors = [];

    foreach ($errors as $field => $messages) {

        $newField = Str::camel($field);

        if ($newField == 'personalDetails.nationalityId') {
            $newField = 'personalDetails.nationalityID';
        }

        if ($field == 'has_agreed_to_terms_and_conditions') {
            $newField = $field;
        }

        $formattedErrors[$newField] = $messages;
    }

    throw ValidationException::withMessages($formattedErrors);
}

    if ($response->status() == 400 && $response->json('code') == '40019') {

        throw ValidationException::withMessages([
            'shortAddress' => [
                'Invalid short address. Please enter your address manually.'
            ]
        ]);
    }

    if (!$response->successful()) {

        abort(502, 'Request failed. Please try again.');
    }

    return $response->json();
}
    public function getPrices($data)
    { return $this->request('get','/api/v1/property/prices',
     [
            'property_cost' => $data['propertyCost'] ?? null,
            'contents_cost' => $data['contentsCost'] ?? null,
        ]
        );
    }

    public function getAddress($shortAddress)
    {
        return $this->request('get','/api/v1/property/address-from-short',['short_address' => $shortAddress]
        );
    }
  public function issuePolicy($data)
{
    $policyData = [

        'insurance_provider' => $data['insuranceProvider'],

        'personal_details' => [
            'name' => $data['personalDetails']['name'],
            'name_ar' => $data['personalDetails']['nameAr'],
            'gender' => $data['personalDetails']['gender'],
            'email' => $data['personalDetails']['email'],
            'phone_number' => $data['personalDetails']['phoneNumber'],
            'birthdate' => $data['personalDetails']['birthdate'],
            'nationality' => $data['personalDetails']['nationality'],
            'nationality_id' => $data['personalDetails']['nationalityID'],
        ],

        'building_details' => [
            'building_age' => $data['buildingDetails']['buildingAge'],
            'building_type' => $data['buildingDetails']['buildingType'],
            'apartment_size' => $data['buildingDetails']['apartmentSize'],
        ],

        'address' => [
            'street_name' => $data['address']['streetName'],
            'building_number' => $data['address']['buildingNumber'],
            'district_name' => $data['address']['districtName'],
            'city_name' => $data['address']['cityName'],
            'additional_number' => $data['address']['additionalNumber'],
            'zip_code' => $data['address']['zipCode'],
            'unit_number' => $data['address']['unitNumber'],
        ],

        'property_cost' => $data['propertyCost'] ?? null,
        'contents_cost' => $data['contentsCost'] ?? null,
        'iban' => $data['iban'],
        'start_date' => $data['startDate'],
        'has_agreed_to_terms_and_conditions' => true,

        'redirect_url' => config('services.yasmina.frontend_url')
            . '/payment/result?yasmina_policy_id=policyID',
    ];

    return $this->request(
        'post',
        '/api/v1/property/policies',
        $policyData
    );
}
   public function getPolicy($id)
{
    $response = $this->request('get','/api/v1/property/policies/' . $id);
    return $response['data'] ?? [];
}
}