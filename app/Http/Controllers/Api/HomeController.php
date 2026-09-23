<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\NearbyDoctorsRequest;
use App\Http\Resources\DoctorResource;
use App\Http\Resources\RatingResource;
<<<<<<< HEAD
use App\Http\Resources\SpecialistsResource;
=======
use App\Http\Resources\Search\SpecialistsResource;
>>>>>>> 649c7ac (fix favorites and booking)
use App\Models\Rating;
use App\Models\Specialist;
use Illuminate\Http\Request;
use App\Http\Traits\ApiResponse;

use App\Models\Doctor;

class HomeController extends Controller
{
    //
    use ApiResponse;
    public function specialties()
    {
    $specialties = Specialist::all();
    return $this->successResponse(SpecialistsResource::collection($specialties), 'Specialties retrieved successfully');
    }

    public function nearbyDoctors(NearbyDoctorsRequest $request)
    {
        $request->validated();
    $latitude = $request->input('latitude');
    $longitude = $request->input('longitude');

    $query = Doctor::query();


    if ($latitude && $longitude) {
        $query->select('*')
            ->selectRaw(
                "(6371 * acos(cos(radians(?)) * cos(radians(latitude)) * cos(radians(longitude) - radians(?)) + sin(radians(?)) * sin(radians(latitude)))) AS distance",
                [$latitude, $longitude, $latitude]
            )
            ->orderBy('distance', 'asc');
    } else {

        $query->orderBy('rating_avg', 'desc');
    }

    $doctors = $query->take(10)->get();

    return $this->successResponse(DoctorResource::collection($doctors), 'Nearby doctors retrieved successfully');
    }

    public function topRatedDoctors()
    {
        $doctors = Doctor::query()
            ->orderByDesc('rating_avg')
            ->orderByDesc('ratings_count')
            ->take(10)
            ->get();

        return $this->successResponse(DoctorResource::collection($doctors), 'Top rated doctors retrieved successfully');
    }

    public function reviews(Request $request)
    {
        $reviews=Rating::query()
        ->with(['booking.patient:id,name,profile_image', 'doctor.user:id,name'])
        ->whereNotNull('comment')
        ->latest()
        ->take(10)
        ->get();

        return $this->successResponse(RatingResource::collection($reviews), 'Reviews retrieved successfully');
    }
    
}
