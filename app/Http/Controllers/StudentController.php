<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Application\Student\Commands\CreateStudentUseCase;
use App\Application\Student\Commands\DeleteStudentUseCase;
use App\Application\Student\Commands\UpdateStudentUseCase;
use App\Application\Student\Queries\ListStudentsUseCase;
use App\Application\Student\Queries\ShowStudentUseCase;
use App\Application\Student\Queries\GetStudentSubjectsUseCase;
use App\Http\Requests\Students\ListStudentsRequest;
use App\Http\Requests\Students\StoreStudentRequest;
use App\Http\Requests\Students\UpdateStudentRequest;
use App\Http\Resources\Students\StudentResource;
use App\Http\Resources\Subjects\SubjectResource;
use App\Models\Student;
use Illuminate\Http\JsonResponse;

final class StudentController extends Controller
{
    public function index(ListStudentsRequest $request, ListStudentsUseCase $useCase): JsonResponse
    {
        $students = $useCase->execute($request->toDto());

        return $this->jsonResponse([
            'success' => true,
            'data' => StudentResource::collection($students->items())->resolve(),
            'error' => null,
            'meta' => [
                'page' => $students->currentPage(),
                'per_page' => $students->perPage(),
                'total' => $students->total(),
                'last_page' => $students->lastPage(),
            ],
        ]);
    }

    public function store(StoreStudentRequest $request, CreateStudentUseCase $useCase): JsonResponse
    {
        $student = $useCase->execute($request->toDto());

        return $this->jsonResponse([
            'success' => true,
            'data' => StudentResource::make($student)->resolve(),
            'error' => null,
            'meta' => null,
        ], 201);
    }

    public function show(Student $student, ShowStudentUseCase $useCase): JsonResponse
    {
        $student = $useCase->execute($student);

        return $this->jsonResponse([
            'success' => true,
            'data' => StudentResource::make($student)->resolve(),
            'error' => null,
            'meta' => null,
        ]);
    }

    public function update(Student $student, UpdateStudentRequest $request, UpdateStudentUseCase $useCase): JsonResponse
    {
        $student = $useCase->execute($student, $request->toDto());

        return $this->jsonResponse([
            'success' => true,
            'data' => StudentResource::make($student)->resolve(),
            'error' => null,
            'meta' => null,
        ]);
    }

    public function destroy(Student $student, DeleteStudentUseCase $useCase): JsonResponse
    {
        $useCase->execute($student);

        return $this->jsonResponse([
            'success' => true,
            'data' => null,
            'error' => null,
            'meta' => null,
        ], 204);
    }

    public function subjects(Student $student, GetStudentSubjectsUseCase $useCase): JsonResponse
    {
        $subjects = $useCase->execute($student);

        return $this->jsonResponse([
            'success' => true,
            'data' => SubjectResource::collection($subjects)->resolve(),
            'error' => null,
            'meta' => null,
        ]);
    }
}
