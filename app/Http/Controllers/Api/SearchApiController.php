<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Search\SearchRequest;
use App\Http\Resources\Search\DoctorResource;
use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\JsonResponse;

class SearchApiController extends Controller
{
    public function __invoke(SearchRequest $request): JsonResponse
    {
        $search = $request->string('search')->trim()->toString();

        $doctorUsers = User::search($search)
            ->where('role', 'doctor')
            ->get();

        $doctors = Doctor::query()
            ->with([
                'user',
                'specialist',
            ])
            ->whereIn('user_id', $doctorUsers->pluck('id'))
            ->paginate(10);

        return response()->json([
            'message' => 'Search results fetched successfully',
            'data' => DoctorResource::collection($doctors),
        ]);
    }
}