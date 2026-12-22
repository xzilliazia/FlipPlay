<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaImageRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\JsonResponse;
use RuntimeException;

class MediaImageController extends Controller
{
    /**
     * Store a creator-uploaded media cover image on the public disk and save its accessible URL.
     */
    public function store(StoreMediaImageRequest $request, Media $media): MediaResource|JsonResponse
    {
        abort_unless((int) $media->creator_user_id === (int) $request->user()->id, 404);

        $storedPath = $request->file('image')->storePublicly("media/{$request->user()->id}", 'public');

        if ($storedPath === false) {
            throw new RuntimeException('Unable to store uploaded media image.');
        }

        $publicImageUrl = $request->getSchemeAndHttpHost().'/storage/'.ltrim($storedPath, '/');
        $media->update(['image' => $publicImageUrl]);

        return MediaResource::make($media->load('users'));
    }
}
