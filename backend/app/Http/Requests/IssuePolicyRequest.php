<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class IssuePolicyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [

            // Insurance Provider
            'insuranceProvider' => 'required|in:medgulf,walaa,takaful_alrajhi',

            // Personal Details
            'personalDetails' => 'required|array',
            'personalDetails.name' => 'required|string|max:255|not_regex:/\p{Arabic}/u',
            'personalDetails.nameAr' => 'required|string|max:255',
            'personalDetails.gender' => 'required|in:M,F',
            'personalDetails.email' => 'required|string|max:255',
            'personalDetails.phoneNumber' => 'required|string|regex:/^\+\d{10,15}$/',
            'personalDetails.birthdate' => 'required|date',
            'personalDetails.nationality' => 'required|string',
            'personalDetails.nationalityID' => 'required|string|max:20',

            // Building Details
            'buildingDetails' => 'required|array',
            'buildingDetails.buildingAge' => 'required|integer|min:0',
            'buildingDetails.buildingType' => 'required|in:apartment,villa,private_accommodation',
            'buildingDetails.apartmentSize' => 'required|integer|min:0',

            // Address
            'address' => 'required|array',
            'address.streetName' => 'required|string|max:255',
            'address.buildingNumber' => 'required|string|max:50',
            'address.districtName' => 'required|string|max:255',
            'address.cityName' => 'required|string',
            'address.additionalNumber' => 'required|string|max:20',
            'address.zipCode' => 'required|string|max:20',
            'address.unitNumber' => 'required|string|max:20',

            // Insurance Costs
            'propertyCost' => 'nullable|required_without:contentsCost|numeric',
            'contentsCost' => 'nullable|required_without:propertyCost|numeric',

            // Other Details
            'iban' => 'required|string|regex:/^SA[A-Z0-9]{22}$/',
            'startDate' => 'required|date|after:today',
            'has_agreed_to_terms_and_conditions' => 'accepted',
        ];
    }
}