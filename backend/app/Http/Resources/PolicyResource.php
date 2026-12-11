<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PolicyResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'agentName' => $this->user->name,
            'yasminaPolicyID' => $this->yasminaPolicyID,
            'customerName' => $this->customerName,
            'customerNationalityID' => $this->customerNationalityID,
            'personalDetails' => $this->personalDetails,
            'buildingDetails' => $this->buildingDetails,
            'address' => $this->address,
            'insuranceProvider' => $this->insuranceProvider,
            'propertyCost' => $this->propertyCost,
            'contentsCost' => $this->contentsCost,
            'startDate' => $this->startDate->format('Y-m-d'),
            'has_agreed_to_terms_and_conditions' => $this->has_agreed_to_terms_and_conditions,
            'price' => $this->price,
            'status' => $this->status,
            'paymentLink' => $this->paymentLink,
            'policyUrl' => $this->policyUrl,
            'invoiceUrl' => $this->invoiceUrl,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
