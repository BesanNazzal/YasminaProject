<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\IssuePolicyRequest;
use App\Http\Resources\PolicyResource;
use App\Models\Policy;
use App\Services\YasminaService;
use App\Http\Requests\PolicyListRequest;
use Illuminate\Support\Facades\Gate;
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
    public function index(PolicyListRequest $request)
{
    $user = $request->user();

    $query = Policy::with('user');

    // Agent policies
    if ($user->role == 'agent') {

        $query->where('user_id', $user->id);

    } elseif ($user->role == 'manager') {

        if ($request->filled('agentId')) {
            $query->where('user_id', $request->agentId);
        }
    } else {
        abort(403, 'Access denied.');
    }

    // Filter by status
    if ($request->filled('status')) {

        $query->where('status', $request->status);
    }

    // Search
    if ($request->filled('search')) {

        $search = $request->search;

        $query->where(function ($q) use ($search) {

            $q->where('customerName', 'like', '%' . $search . '%')
              ->orWhere('customerNationalityID', 'like', '%' . $search . '%');
        });
    }

    // Sorting and pagination
    $policies = $query->latest()->paginate(10);

    return PolicyResource::collection($policies);
}
public function show(Policy $policy)
{
    Gate::authorize('view', $policy);

    return new PolicyResource($policy);
}
public function refresh(Policy $policy, YasminaService $yasmina)
{
    Gate::authorize('update', $policy);

    $response = $yasmina->getPolicy($policy->yasminaPolicyID);

    if (!isset($response['status'])) {
        abort(502, 'Invalid policy response from Yasmina.');
    }

    $policy->update([
        'status' => $response['status'],
        'price' => $response['price'] ?? $policy->price,
        'paymentLink' => $response['payment_link'] ?? $policy->paymentLink,
        'policyUrl' => $response['policy_url'] ?? $policy->policyUrl,
        'invoiceUrl' => $response['invoice_url'] ?? $policy->invoiceUrl,
    ]);

    return new PolicyResource($policy);
}
public function paymentResult($yasminaId, YasminaService $yasmina)
{
    $policy = Policy::where('yasminaPolicyID', $yasminaId)
        ->firstOrFail();

    return $this->refresh($policy, $yasmina);
}
}
