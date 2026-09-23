<?php

namespace App\Http\Controllers;

use App\Http\Requests\DeleteAccountRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Services\OtpService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AccountController extends Controller
{
    public function __construct(protected OtpService $otpService) {}

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    public function requestDeletion(DeleteAccountRequest $request)
    {
        $validated = $request->validated();

        if (! $this->otpService->send($validated['phone'], 'delete-account')) {
            return $this->error([], 'Unable to send verification code. Please try again in a few moments.', 500);
        }

        return $this->success([], 'OTP sent successfully', 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VerifyOtpRequest $request)
    {
        $validated = $request->validated();

        $user = auth('api')->user();

        if ($user->phone !== $validated['phone']) {
            return $this->error([], 'Unauthorized action.', 403);
        }

        if (! $this->otpService->verify($validated['phone'], 'delete-account', $validated['code'])) {
            return $this->error([], 'Your OTP is not valid', 422);
        }

        DB::transaction(function () use ($user) {
            $user->refreshTokens()->delete();
            $user->delete();
        });

        auth('api')->logout();

        return $this->success([], 'Account deleted successfully.', 200);
    }
}
