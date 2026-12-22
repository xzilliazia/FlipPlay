<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MediaController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $search = request()->string('search')->trim()->toString();
        $type = request()->string('type')->trim()->toString();

        $media = Media::query()
            ->with('users')
            ->when($search !== '', fn (Builder $query) => $query->where('title', 'like', "%{$search}%"))
            ->when($type !== '', fn (Builder $query) => $query->where('type', $type))
            ->orderBy('title')
            ->orderBy('type')
            ->get();

        return MediaResource::collection($media);
    }

    public function store(StoreMediaRequest $request): JsonResponse
    {
        $media = Media::create([
            ...$request->validated(),
            'creator_user_id' => $request->user()->id,
        ])->load('users');

        return MediaResource::make($media)->response()->setStatusCode(201);
    }

    public function show(Media $media): MediaResource
    {
        return MediaResource::make($media->load('users'));
    }

    public function update(UpdateMediaRequest $request, Media $media): MediaResource
    {
        abort_unless((int) $media->creator_user_id === (int) $request->user()->id, 404);

        $media->update($request->validated());

        return MediaResource::make($media->load('users'));
    }

    public function destroy(Media $media): Response
    {
        abort_unless((int) $media->creator_user_id === (int) request()->user()->id, 404);

        $media->delete();

        return response()->noContent();
    }
}
