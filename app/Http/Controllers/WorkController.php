<?php

namespace App\Http\Controllers;

use App\Http\Resources\WorkResource;
use App\Models\Work;

class WorkController extends Controller
{
    public function listPublished()
    {
        $works = Work::with('user')->where('status', Work::STATUS_PUBLISHED)->get();

        return $this->success([
            'works' => WorkResource::collection($works),
        ], 'Works retrieved successfully');
    }
}
