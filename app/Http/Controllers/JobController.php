<?php

namespace App\Http\Controllers;

use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class JobController extends Controller
{
    /**
     * @OA\Get(
     *     path="/api/jobs",
     *     summary="Get all jobs",
     *     description="Retrieve a list of jobs. Supports filters like title, company, location, type_emploi, and secteur.",
     *     tags={"Jobs"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(name="title", in="query", description="Filter by title", @OA\Schema(type="string")),
     *     @OA\Parameter(name="company", in="query", description="Filter by company", @OA\Schema(type="string")),
     *     @OA\Parameter(name="location", in="query", description="Filter by location", @OA\Schema(type="string")),
     *     @OA\Parameter(name="type_emploi", in="query", description="Filter by type emploi", @OA\Schema(type="string")),
     *     @OA\Parameter(name="secteur", in="query", description="Filter by secteur", @OA\Schema(type="string")),
     *     @OA\Response(response=200, description="List of jobs retrieved successfully"),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function index(Request $request)
    {
        $query = Job::query();

        if ($request->has('title')) {
            $query->where('title', 'like', '%' . $request->title . '%');
        }

        if ($request->has('company')) {
            $query->where('company', 'like', '%' . $request->company . '%');
        }

        if ($request->has('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->has('type_emploi')) {
            $query->where('type_emploi', $request->type_emploi);
        }

        if ($request->has('secteur')) {
            $query->where('secteur', 'like', '%' . $request->secteur . '%');
        }

        return response()->json([
            'status' => true,
            'data' => $query->latest()->paginate(10),
        ]);
    }

    /**
     * @OA\Post(
     *     path="/api/jobs",
     *     summary="Create a new job",
     *     description="Only users with the 'employeur' or 'admin' role can create jobs.",
     *     tags={"Jobs"},
     *     security={{"bearerAuth": {}}},
     *     @OA\RequestBody(
     *         required=true,
     *         @OA\JsonContent(
     *             required={"title","description","type","type_emploi"},
     *             @OA\Property(property="title", type="string", example="Développeur Laravel"),
     *             @OA\Property(property="company", type="string", example="TechCorp"),
     *             @OA\Property(property="location", type="string", example="Casablanca"),
     *             @OA\Property(property="description", type="string", example="Nous recherchons un développeur Laravel expérimenté."),
     *             @OA\Property(property="salary_min", type="number", example=4000),
     *             @OA\Property(property="salary_max", type="number", example=7000),
     *             @OA\Property(property="type", type="string", enum={"full_time","part_time","contract","remote"}, example="full_time"),
     *             @OA\Property(property="type_emploi", type="string", enum={"stage","stage_preembauche","premier_emploi","emploi"}, example="stage"),
     *             @OA\Property(property="secteur", type="string", example="Informatique")
     *         )
     *     ),
     *     @OA\Response(response=201, description="Job created successfully"),
     *     @OA\Response(response=403, description="Forbidden"),
     *     @OA\Response(response=401, description="Unauthenticated")
     * )
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        if (!$user->hasAnyRole(['employeur', 'admin'])) {
            return response()->json(['message' => 'Access denied'], 403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'nullable|string|max:255',
            'location' => 'nullable|string|max:255',
            'description' => 'required|string',
            'salary_min' => 'nullable|numeric',
            'salary_max' => 'nullable|numeric',
            'type' => 'required|in:full_time,part_time,contract,remote',
            'type_emploi' => 'required|in:stage,stage_preembauche,premier_emploi,emploi',
            'secteur' => 'nullable|string|max:255',
        ]);

        $job = Job::create([
            'user_id' => $user->id,
            ...$validated,
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Job created successfully',
            'data' => $job,
        ], 201);
    }

    /**
     * @OA\Get(
     *     path="/api/jobs/{id}",
     *     summary="Get job details",
     *     description="Retrieve details of a specific job.",
     *     tags={"Jobs"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Job found"),
     *     @OA\Response(response=404, description="Job not found")
     * )
     */
    public function show($id)
    {
        $job = Job::findOrFail($id);

        return response()->json([
            'status' => true,
            'data' => $job,
        ]);
    }

    /**
     * @OA\Put(
     *     path="/api/jobs/{id}",
     *     summary="Update a job",
     *     description="Employers can update their own jobs; admins can update any job.",
     *     tags={"Jobs"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\RequestBody(
     *         @OA\JsonContent(
     *             @OA\Property(property="title", type="string", example="Updated Job Title"),
     *             @OA\Property(property="company", type="string", example="Updated Company"),
     *             @OA\Property(property="location", type="string", example="Rabat"),
     *             @OA\Property(property="description", type="string", example="Updated description"),
     *             @OA\Property(property="salary_min", type="number", example=5000),
     *             @OA\Property(property="salary_max", type="number", example=9000),
     *             @OA\Property(property="type", type="string", example="remote"),
     *             @OA\Property(property="type_emploi", type="string", example="premier_emploi"),
     *             @OA\Property(property="secteur", type="string", example="Finance")
     *         )
     *     ),
     *     @OA\Response(response=200, description="Job updated successfully"),
     *     @OA\Response(response=403, description="Unauthorized"),
     *     @OA\Response(response=404, description="Job not found")
     * )
     */
    public function update(Request $request, $id)
    {
        $job = Job::findOrFail($id);
        $user = Auth::user();

        if ($user->id !== $job->user_id && !$user->hasRole('admin')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'sometimes|string|max:255',
            'company' => 'sometimes|string|max:255',
            'location' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'salary_min' => 'nullable|numeric',
            'salary_max' => 'nullable|numeric',
            'type' => 'sometimes|in:full_time,part_time,contract,remote',
            'type_emploi' => 'sometimes|in:stage,stage_preembauche,premier_emploi,emploi',
            'secteur' => 'nullable|string|max:255',
        ]);

        $job->update($validated);

        return response()->json([
            'status' => true,
            'message' => 'Job updated successfully',
            'data' => $job,
        ]);
    }

    /**
     * @OA\Delete(
     *     path="/api/jobs/{id}",
     *     summary="Delete a job",
     *     description="Employers can delete their own jobs; admins can delete any job.",
     *     tags={"Jobs"},
     *     security={{"bearerAuth": {}}},
     *     @OA\Parameter(name="id", in="path", required=true, @OA\Schema(type="integer")),
     *     @OA\Response(response=200, description="Job deleted successfully"),
     *     @OA\Response(response=403, description="Unauthorized"),
     *     @OA\Response(response=404, description="Job not found")
     * )
     */
    public function destroy($id)
    {
        $job = Job::findOrFail($id);
        $user = Auth::user();

        if ($user->id !== $job->user_id && !$user->hasRole('admin')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $job->delete();

        return response()->json([
            'status' => true,
            'message' => 'Job deleted successfully',
        ]);
    }
}
