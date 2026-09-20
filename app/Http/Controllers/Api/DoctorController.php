<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DoctorProfileResource;
use App\Models\Doctor;
use App\Services\DoctorProfileService;
use App\Traits\ApiResponseTrait;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    use ApiResponseTrait;

    public function __construct(
        protected DoctorProfileService $doctorProfileService
    ) {}

    /**
     * Display the specified doctor profile.
     */
    public function show(Request $request, Doctor $doctor): JsonResponse
    {
        $slotDate = $request->query('date');

        $userLat = $request->filled('latitude') ? (float) $request->query('latitude') : null;
        $userLng = $request->filled('longitude') ? (float) $request->query('longitude') : null;

        $user = $request->user('sanctum');

        $doctorProfile = $this->doctorProfileService->getDoctorProfile($doctor, $slotDate);

        if (! $doctorProfile) {
            return $this->notFoundResponse('Doctor not found.');
        }

        $extraData = [
            'is_favorite' => $this->doctorProfileService->isFavorite($doctorProfile, $user),
            'patients_count' => $this->doctorProfileService->getPatientsCount($doctorProfile),
            'distance' => $this->doctorProfileService->getDoctorDistance($doctorProfile, $userLat, $userLng),
        ];

        return $this->successResponse(new DoctorProfileResource($doctorProfile, $extraData));
    }
}
