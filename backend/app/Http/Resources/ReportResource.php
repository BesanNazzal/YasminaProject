<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReportResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
      return [
            'agentId' => $this->id,
            'agentName' => $this->name,
            'totalPolicies' => $this->totalPolicies,
            'paidPolicies' => $this->paidPolicies,
            'totalPaidPrice' => (float) $this->totalPaidPrice,
        ];
    }
}
