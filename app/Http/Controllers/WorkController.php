<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplyWorkRequest;
use App\Http\Requests\CreateWorkRequest;
use App\Http\Resources\ApplicationResource;
use App\Http\Resources\WorkResource;
use App\Models\Work;
use Symfony\Component\HttpFoundation\Response;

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

    public function apply($work_id, ApplyWorkRequest $request)
    {
        $work = Work::where('id', $work_id)->first();
        if (! $work) {
            return $this->error('Work not found', Response::HTTP_NOT_FOUND);
        }

        if ($work->status !== Work::STATUS_PUBLISHED) {
            return $this->error('Cannot apply to a work that is not published', Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        if ($work->applications()->where('user_id', $request->user()->id)->exists()) {
            return $this->error('You have already applied to this work', Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        // We're sure that work now is published, and user has not applied yet, so we can create the application
        $cover_letter_path = $request->file('cover_letter')->store('cover_letters');

        $application = $work->applications()->create([
            'user_id' => $request->user()->id,
            'cover_letter_path' => $cover_letter_path,
        ]);

        return $this->success([
            'application' => new ApplicationResource($application->load('work', 'freelancer')),
        ], 'Application submitted successfully');
    }

    public function listApplications($work_id)
    {
        $work = Work::where('id', $work_id)->first();
        if (! $work) {
            return $this->error('Work not found', Response::HTTP_NOT_FOUND);
        }

        // Prevent employers from viewing applications for works they do not own
        if ($work->user_id !== request()->user()->id) {
            return $this->error('You are not authorized to view applications for this work', Response::HTTP_FORBIDDEN);
        }

        $applications = $work->applications()->with('freelancer')->get();

        return $this->success([
            'applications' => ApplicationResource::collection($applications),
        ], 'Applications retrieved successfully');
    }
}
