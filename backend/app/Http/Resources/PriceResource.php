<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PriceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'insuranceProvider' => $this->resource['insuranceProvider'],
            'name' => $this->resource['name'],
            'nameAr' => $this->resource['name_ar'],
            'logo' => $this->resource['logo'] ?? null,
            'benefits' => $this->resource['benefits']?? $this->resource['coverages'] ?? [],
              'deductiblePercentage' => $this->resource['deductible_percentage'],
            'minimumDeductible' => $this->resource['minimum_deductible'],
            'price' => $this->resource['price'],
        ];
    }
}
