<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\AddressRequest;
use App\Http\Resources\AddressResource;
use App\Services\YasminaService;
class AddressController extends Controller
{
public function index(AddressRequest $request, YasminaService $yasmina)
{
    $data = $request->validated();

    $address = $yasmina->getAddress($data['shortAddress']);

    return new AddressResource($address);
}
}
