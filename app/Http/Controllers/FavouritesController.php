<?php

namespace App\Http\Controllers;

use App\Http\Requests\Favourites\AddToFavourites;
use App\Http\Resources\FavouritesResources\FavouritesResource;

use App\Models\Favorite;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavouritesController extends Controller
{
    use AuthorizesRequests;
    public function index(Request $request)
    {
        $user = $request->user();
        $favourites = Favorite::query()->with(['doctor.specialist', 'doctor.user'])->where('patient_id', Auth::id())->paginate(10);

        return response()->json(['message' => 'Favorites retrieved successfully', 'data' => FavouritesResource::collection($favourites)], 200);
    }
    public function store(AddToFavourites $request)
    {
        $this->authorize('create', Favorite::class);
        $data = $request->validated();
        $favourite = Favorite::query()->create(['patient_id' => Auth::id(), 'doctor_id' => $data['doctor_id']]);
        $favourite->load(['doctor.specialist', 'doctor.user']);
        return response()->json(['message' => 'Favorites created successfully', 'data' => new FavouritesResource($favourite)], 201);
    }
    public function destroy(Favorite $favourite){
        $this->authorize('delete',$favourite);
        $favourite->delete();
        return response()->json(['message' => 'Favorites deleted successfully'], 200);
    }
}
