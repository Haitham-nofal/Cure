<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PolicieResource;
use App\Models\Policy;
use Illuminate\Http\Request;
use App\Http\Traits\ApiResponse;
class PrivacyPolicyController extends Controller
{
    //
    use ApiResponse;
    public function index()
    {
        $policies=Policy::all();
        return $this->successResponse(PolicieResource::collection($policies), 'Privacy policy retrieved successfully');
    }
}
