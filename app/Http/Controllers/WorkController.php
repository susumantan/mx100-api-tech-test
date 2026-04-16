<?php

namespace App\Http\Controllers;

use App\Http\Requests\CreateWorkRequest;
use App\Http\Resources\WorkResource;
use App\Models\Work;

class WorkController extends Controller
{
    public function create(CreateWorkRequest $request)
    {
        $work = Work::query()->create([
            'user_id' => $request->user()->id,
            'title' => $request->input('title'),
            'status' => $request->input('status'),
        ]);

        return $this->success([
            'work' => new WorkResource($work),
        ], 'Work created successfully');
    }

    public function listPublished()
    {
        $works = Work::with('user')->where('status', Work::STATUS_PUBLISHED)->get();

        return $this->success([
            'works' => WorkResource::collection($works),
        ], 'Works retrieved successfully');
    }
}
