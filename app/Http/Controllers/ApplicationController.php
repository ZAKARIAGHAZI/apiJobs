<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    /**
     * @OA\Post(
     *     path="/api/applications",
     *     summary="Apply for a job (Candidate only)",
     *     description="Candidate submits an application for a specific job. Requires job_id, cover_letter, and resume URL.",
     *     tags={"Applications"},
     *     security={{"bearerAuth": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"job_id","cover_letter","resume_path"},
     *             @OA\Property(property="job_id", type="integer", example=1),
     *             @OA\Property(property="cover_letter", type="string", example="I am very interested in this position."),
     *             @OA\Property(property="resume_path", type="string", format="url", example="https://example.com/resume.pdf")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Application submitted successfully"),
     *     @OA\Response(response=409, description="You already applied for this job"),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function store(Request $request)
    {
        $request->validate([
            'job_id' => 'required|exists:jobs,id',
            'cover_letter' => 'required|string',
            'resume_path' => 'required|url',
        ]);

        $user = Auth::user();

        if (Application::where('user_id', $user->id)->where('job_id', $request->job_id)->exists()) {
            return response()->json(['message' => 'You already applied for this job.'], 409);
        }

        $application = Application::create([
            'user_id' => $user->id,
            'job_id' => $request->job_id,
            'cover_letter' => $request->cover_letter,
            'resume_path' => $request->resume_path,
        ]);

        return response()->json([
            'message' => 'Application submitted successfully.',
            'application' => $application
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/applications",
     *     summary="Get all applications of authenticated candidate",
     *     description="Retrieve a list of applications submitted by the authenticated candidate.",
     *     tags={"Applications"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Response(response=200, description="List of applications"),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function index()
    {
        $applications = Application::where('user_id', Auth::id())->with('job')->get();
        return response()->json($applications);
    }

    /**
     * @OA\Get(
     *     path="/api/jobs/{jobId}/applications",
     *     summary="Get all applications for a job (Employer only)",
     *     description="Retrieve a list of applications submitted for a specific job. Only the employer who owns the job can access this.",
     *     tags={"Applications"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="jobId",
     *         in="path",
     *         description="ID of the job",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\Response(response=200, description="List of applications for this job"),
     *     @OA\Response(response=403, description="Unauthorized"),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function jobApplications($jobId)
    {
        $job = Job::findOrFail($jobId);

        if (Auth::id() !== $job->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $applications = Application::where('job_id', $jobId)->with('user')->get();
        return response()->json($applications);
    }

    /**
     * @OA\Put(
     *     path="/api/applications/{id}/status",
     *     summary="Update application status (Employer only)",
     *     description="Update the status of a candidate's application. Only the employer who owns the job can update it.",
     *     tags={"Applications"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(
     *         name="id",
     *         in="path",
     *         description="ID of the application",
     *         required=true,
     *         @OA\Schema(type="integer")
     *     ),
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"status"},
     *             @OA\Property(property="status", type="string", enum={"pending","accepted","rejected"}, example="accepted")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Status updated successfully"),
     *     @OA\Response(response=403, description="Unauthorized"),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => 'required|in:pending,accepted,rejected']);

        $application = Application::findOrFail($id);
        $job = $application->job;

        if (Auth::id() !== $job->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $application->update(['status' => $request->status]);

        return response()->json(['message' => 'Status updated successfully.', 'application' => $application]);
    }
}
