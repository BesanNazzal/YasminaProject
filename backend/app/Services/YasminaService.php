<?php

namespace App\Services;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Cache;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Validation\ValidationException;

class YasminaService
{
    public function AccessToken()
    {
        $token = Cache::get('yasmina_token');
        if ($token) { return $token;
        }
        try {
            $response = Http::timeout(60)->post(
             config('services.yasmina.base_url') . '/oauth/token', [
            'grant_type' => 'client_credentials',
            'client_id' => config('services.yasmina.client_id'),
            'client_secret' => config('services.yasmina.client_secret'),]);
        } 
        catch (ConnectionException $e) {abort(503, 'Error in connection.');
        }
        if (!$response->successful()) {
            abort(502, 'Failed to get access token.');
        }
        $data = $response->json();
        Cache::put( 'yasmina_token',
            $data['access_token'],
            $data['expires_in']
        );
        return $data['access_token'];
    }
    public function request($method, $endpoint, $data = [])
    {
        $url = config('services.yasmina.base_url') . $endpoint;
        try {
            $token = $this->AccessToken();
            $response = Http::withToken($token)->acceptJson()->timeout(30)->$method($url, $data);
            if ($response->status() == 401) {
            Cache::forget('yasmina_token');
             $token = $this->AccessToken();
            $response = Http::withToken($token) ->acceptJson()->timeout(30)->$method($url, $data);
            }
        } catch (ConnectionException $e) {
            abort(503, 'Error in connection.');
        }
        if ($response->status() == 422) {
            throw ValidationException::withMessages(
                $response->json('details')
                ?? $response->json('errors')
                ?? ['general' => ['Invalid data.']]
            );
        }
        if (!$response->successful()) {
            abort(502, 'Request failed. Please try again.');
        }

        return $response->json();
    }
    public function getPrices($data)
    { return $this->request('get','/api/v1/property/prices',
     [
            'property_cost' => $data['propertyCost'] ?? null,
            'contents_cost' => $data['contentsCost'] ?? null,
        ]
        );
    }

    public function getAddress($shortAddress)
    {
        return $this->request('get','/api/v1/property/address-from-short',['short_address' => $shortAddress]
        );
    }
    public function issuePolicy($data)
    {
        return $this->request('post','/api/v1/property/policies',$data
        );
    }
    public function getPolicy($id)
    {
    return $this->request('get','/api/v1/property/policies/' . $id);
    }
}