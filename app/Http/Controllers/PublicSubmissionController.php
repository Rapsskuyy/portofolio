<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuestbookRequest;
use App\Http\Requests\StoreTestimonialRequest;
use App\Models\GuestBook;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;

class PublicSubmissionController extends Controller
{
    public function storeTestimonial(StoreTestimonialRequest $request): JsonResponse
    {
        if (! $request->filled('website')) {
            Testimonial::create($request->sanitizedPayload());
        }

        return response()->json([
            'message' => 'Terima kasih. Testimoni Anda sedang menunggu moderasi.',
        ], 201);
    }

    public function storeGuestbook(StoreGuestbookRequest $request): JsonResponse
    {
        if (! $request->filled('website')) {
            GuestBook::create($request->sanitizedPayload());
        }

        return response()->json([
            'message' => 'Pesan pribadi Anda sudah diterima.',
        ], 201);
    }
}
