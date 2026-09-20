<?php

namespace App\Http\Controllers\Api;
use App\Http\Traits\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\FaqsResource;
use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    //
    use ApiResponse;
public function index()
{
    $faqs=Faq::all();
    return $this->successResponse(FaqsResource::collection($faqs), 'FAQs retrieved successfully');
}
}
