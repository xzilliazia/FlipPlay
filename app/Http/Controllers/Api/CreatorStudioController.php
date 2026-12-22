<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CreatorStudioController extends MediaController
{
    public function index(): AnonymousResourceCollection
    {
        $media = Media::query()
            ->with('users')
            ->where('creator_user_id', request()->user()->id)
            ->orderBy('title')
            ->orderBy('type')
            ->get();

        return MediaResource::collection($media);
    }

    public function show(Media $media): MediaResource
    {
        abort_unless((int) $media->creator_user_id === (int) request()->user()->id, 404);

        return parent::show($media);
    }
}
