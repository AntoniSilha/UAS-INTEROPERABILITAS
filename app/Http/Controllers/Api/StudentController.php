<?php

namespace App\Http\Controllers\Api;

use App\Enums\StudentStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Student\IndexStudentRequest;
use App\Http\Requests\Student\StoreStudentRequest;
use App\Http\Requests\Student\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class StudentController extends Controller
{
    public function index(IndexStudentRequest $request): AnonymousResourceCollection
    {
        $user = $request->user();
        $filters = $request->validated();

        $students = Student::query()
            ->search($filters['search'] ?? null)
            ->programStudi($filters['program_studi'] ?? null)
            ->when(
                isset($filters['angkatan']),
                fn (Builder $query) => $query->where('angkatan', $filters['angkatan'])
            )
            ->when(
                isset($filters['status']),
                fn (Builder $query) => $query->where('status', $filters['status'])
            )
            ->when(
                ! $user->role->canManageStudents(),
                fn (Builder $query) => $query->where('user_id', $user->id)
            )
            ->latest()
            ->paginate($filters['per_page'] ?? 15)
            ->withQueryString();

        return StudentResource::collection($students);
    }

    public function store(StoreStudentRequest $request): JsonResponse
    {
        $data = $request->validated();
        $data['status'] = $data['status'] ?? StudentStatus::Aktif;
        $student = Student::create($data);

        return (new StudentResource($student))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(Student $student): StudentResource
    {
        Gate::authorize('view', $student);

        return new StudentResource($student);
    }

    public function update(UpdateStudentRequest $request, Student $student): StudentResource
    {
        Gate::authorize('update', $student);
        $student->update($request->validated());

        return new StudentResource($student->refresh());
    }

    public function destroy(Student $student): Response
    {
        Gate::authorize('delete', $student);
        $student->delete();

        return response()->noContent();
    }
}
