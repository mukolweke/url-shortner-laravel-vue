<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\UrlResource;
use App\Services\UrlService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class UrlController extends Controller
{
    public function __construct(private readonly UrlService $urlService)
    {}

    public function index()
    {
        // list them
        $urls = $this->urlService->list();

        return response()->json($urls);
    }

    public function store(Request $request)
    {
        // validation
        $validated = $request->validate([
            'original_url' => ['required', 'url', 'max:2048'],
            'custom_alias' => ['nullable', 'max:50', 'alpha_dash'],
            'expire_at' => ['nullable', 'date', 'after:now'],
        ]);

        // send to service

        try {
            $url = $this->urlService->shorten(
                $validated['original_url'],
                $validated['custom_alias'] ?? null,
                $validated['expire_at'] ?? now()->addDay(),
            );
        } catch (ValidationException $e)
        {
            return response()->json(['errors' => $e->errors()], 422);
        }

        return response()->json([
            'message' => 'URL shorten successfully',
            'data' => new UrlResource($url)
        ], 201);
    }

    public function destroy(int $id)
    {
        $this->urlService->delete($id);

        return response()->json(['message' => 'Url Deleted']);
    }


    // supposed to be on web controller
    public function redirect(string $slug)
    {
        try{
            $url = $this->urlService->resolveClicks($slug);
        } catch (ModelNotFoundException $e) {
            abort(404, 'Short Url not found or has expired');
        }

        return redirect()->away($url->original_url);
    }
}
