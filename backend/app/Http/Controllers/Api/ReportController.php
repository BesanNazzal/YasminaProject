<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Resources\ReportResource;
use App\Models\User;
class ReportController extends Controller
{
    //
     public function index()
    {
        $agents = User::where('role', 'agent')->get();

        foreach ($agents as $agent) {

            $agent->totalPolicies = $agent->policies()->count();

            $agent->paidPolicies = $agent->policies()
                ->where('status', 1)
                ->count();

            $agent->totalPaidPrice = $agent->policies()
                ->where('status', 1)
                ->sum('price');
        }

        return ReportResource::collection($agents);
    }
}
