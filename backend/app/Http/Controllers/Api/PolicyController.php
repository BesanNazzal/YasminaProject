<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\IssuePolicyRequest;
use App\Http\Resources\PolicyResource;
use App\Models\Policy;
use App\Services\YasminaService;
class PolicyController extends Controller
{
    public function store(
        IssuePolicyRequest $request,
        YasminaService $yasmina
    )
    {
        $data = $request->validated();

        // Issue policy from Yasmina
        $response = $yasmina->issuePolicy($data);

        if (!isset(
            $response['id'],
            $response['price'],
            $response['status'],
            $response['payment_link']
        )) {
            abort(502, 'Invalid policy response from Yasmina.');
        }

        // Save policy in our database
        $policy = Policy::create([

            'user_id' => $request->user()->id,

            'yasminaPolicyID' => $response['id'],

            'customerName' => $data['personalDetails']['name'],

            'customerNationalityID' => $data['personalDetails']['nationalityID'],

            'personalDetails' => $data['personalDetails'],

            'buildingDetails' => $data['buildingDetails'],

            'address' => $data['address'],

            'insuranceProvider' => $data['insuranceProvider'],

            'propertyCost' => $data['propertyCost'] ?? null,

            'contentsCost' => $data['contentsCost'] ?? null,

            'startDate' => $data['startDate'],

            'has_agreed_to_terms_and_conditions' => true,

            'price' => $response['price'],

            'status' => $response['status'],

            'paymentLink' => $response['payment_link'],

            'policyUrl' => $response['policy_url'] ?? null,

            'invoiceUrl' => $response['invoice_url'] ?? null,
        ]);

        return (new PolicyResource($policy))
            ->response()
            ->setStatusCode(201);
    }
}
