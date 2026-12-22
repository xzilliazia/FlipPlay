<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\MediaResource;
use App\Http\Resources\UserResource;
use App\Models\Media;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\DB;

class UserCollectionController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        return UserResource::collection(User::query()->with('media')->orderBy('id')->get());
    }

    public function show(User $user): AnonymousResourceCollection
    {
        return MediaResource::collection($user->media()->with('users')->orderBy('title')->get());
    }

    public function store(User $user, Media $media): JsonResponse|MediaResource
    {
        $attached = DB::transaction(function () use ($user, $media): bool {
            $lockedUser = User::query()->lockForUpdate()->findOrFail($user->getKey());

            if ($lockedUser->media()->whereKey($media->getKey())->exists()) {
                return false;
            }

            $lockedUser->media()->attach($media->getKey());

            return true;
        });

        if (! $attached) {
            return response()->json([
                'message' => 'Media is already in this user collection.',
            ], 409);
        }

        return MediaResource::make($media->load('users'))
            ->response()
            ->setStatusCode(201);
    }

    public function destroy(User $user, Media $media): JsonResponse
    {
        if (! $user->media()->detach($media->getKey())) {
            return response()->json([
                'message' => 'Media is not in this user collection.',
            ], 404);
        }

        return response()->json([
            'message' => 'Media removed from the user collection.',
        ]);
    }
}
