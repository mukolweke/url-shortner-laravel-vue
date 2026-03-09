<?php

namespace App\Services;

use App\Http\Resources\UrlResource;
use App\Models\Url;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class UrlService
{
    public function list(int $perPage = 10)
    {
        $urls = Url::latest()->paginate($perPage);

        UrlResource::collection($urls);

        return $urls;
    }

    public function shorten(string $originalUrl, ?string $customAlias = null, ?string $expiresAt = null)
    {
        // validate unique
        if ($customAlias) {
            $urlExist = Url::where('custom_alias', $customAlias)->exists();

            if($urlExist) {
                throw ValidationException::withMessages([
                    'custom_alias' => 'This alias ' . $customAlias .' is already taken',
                ]);
            }
        }

        return Url::create([
            'original_url' => $originalUrl,
            'short_code' => $this->generateUniqueCode(),
            'custom_alias' => $customAlias ?: null,
            'expire_at' => $expiresAt ?: null
        ]);
    }

    // track click
    public function resolveClicks(string $slug)
    {
        $url = Url::active()
            ->where('short_code', $slug)
            ->orWhere('custom_alias', $slug)
            ->firstOrFail();

        $url->increment('clicks');

        return $url;
    }


    // Generate short code
    public function generateUniqueCode()
    {
        // loop
        do {
            $code = Str::random(6);
        } while (Url::where('short_code', $code)->exists());

        return $code;
    }

    public function delete(int $id)
    {
        Url::findOrFail($id)->delete();
    }
}
