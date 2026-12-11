<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\PriceRequest;
use App\Http\Resources\PriceResource;
use App\Services\YasminaService;
class PriceController extends Controller
{

 public function index(PriceRequest $request, YasminaService $yasmina)
    {
        $data = $request->validated();

        $response = $yasmina->getPrices($data);

        $prices = [];

        foreach ($response as $provider => $price) {

            $price['insuranceProvider'] = $provider;

            $prices[] = $price;
        }

        $prices = collect($prices)->sortBy('price')->values();

        return PriceResource::collection($prices);
    }
}
