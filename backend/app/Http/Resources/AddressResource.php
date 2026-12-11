<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AddressResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'buildingNumber' => $this->resource['building_number'],
            'zipCode' => $this->resource['zip_code'],
            'additionalNumber' => $this->resource['additional_number'],
            'streetName' => $this->resource['street_name'],
            'districtName' => $this->resource['district_name'],
            'cityName' => $this->resource['city_name'],
        ];
    }
}
