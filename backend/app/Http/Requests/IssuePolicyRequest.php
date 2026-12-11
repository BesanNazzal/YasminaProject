<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class IssuePolicyRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return  true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
           
            // Insurance Provider
            'insuranceProvider' => 'required|in:medgulf,walaa,takaful_alrajhi',

            // Personal Details
            'personalDetails' => 'required|array',
            'personalDetails.name' => 'required|string',
            'personalDetails.nameAr' => 'required|string',
            'personalDetails.gender' => 'required|in:M,F',
            'personalDetails.email' => 'required|email',
            'personalDetails.phoneNumber' => 'required|string',
            'personalDetails.birthdate' => 'required|date|before:today',
            'personalDetails.nationality' => 'required|string|size:2',
            'personalDetails.nationalityID' => 'required|string',

            // Building Details
            'buildingDetails' => 'required|array',
            'buildingDetails.buildingAge' => 'required|integer|min:0',
            'buildingDetails.buildingType' => 'required|in:apartment,villa,private_accommodation',
            'buildingDetails.apartmentSize' => 'required|numeric|min:1',

            // Address
            'address' => 'required|array',
            'address.streetName' => 'required|string',
            'address.buildingNumber' => 'required|string',
            'address.districtName' => 'required|string',
            'address.cityName' => 'required|string',
            'address.additionalNumber' => 'required|string',
            'address.zipCode' => 'required|string',
            'address.unitNumber' => 'required|string',

            // Insurance Costs
            'propertyCost' => 'nullable|required_without:contentsCost|numeric|min:1',
            'contentsCost' => 'nullable|required_without:propertyCost|numeric|min:1',

            // Other Details
            'iban' => 'required|string|regex:/^SA[0-9]{22}$/',
            'startDate' => 'required|date|after:today',
            'has_agreed_to_terms_and_conditions' => 'required|accepted',
        ];
    }
}
