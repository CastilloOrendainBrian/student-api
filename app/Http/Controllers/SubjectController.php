<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Application\Subject\Commands\CreateSubjectUseCase;
use App\Application\Subject\Commands\DeleteSubjectUseCase;
use App\Application\Subject\Commands\UpdateSubjectUseCase;
use App\Application\Subject\Queries\ListSubjectsUseCase;
use App\Application\Subject\Queries\ShowSubjectUseCase;
use App\Http\Requests\Subjects\ListSubjectsRequest;
use App\Http\Requests\Subjects\StoreSubjectRequest;
use App\Http\Requests\Subjects\UpdateSubjectRequest;
use App\Http\Resources\Subjects\SubjectResource;
use App\Models\Subject;
use Illuminate\Http\JsonResponse;

final class SubjectController extends Controller
{
    public function index(ListSubjectsRequest $request, ListSubjectsUseCase $useCase): JsonResponse
    {
        $subjects = $useCase->execute($request->toDto());

        return $this->jsonResponse([
            'success' => true,
            'data' => SubjectResource::collection($subjects->items())->resolve(),
            'error' => null,
            'meta' => [
                'page' => $subjects->currentPage(),
                'per_page' => $subjects->perPage(),
                'total' => $subjects->total(),
                'last_page' => $subjects->lastPage(),
            ],
        ]);
    }

    public function store(StoreSubjectRequest $request, CreateSubjectUseCase $useCase): JsonResponse
    {
        $subject = $useCase->execute($request->toDto());

        return $this->jsonResponse([
            'success' => true,
            'data' => SubjectResource::make($subject)->resolve(),
            'error' => null,
            'meta' => null,
        ], 201);
    }

    public function show(Subject $subject, ShowSubjectUseCase $useCase): JsonResponse
    {
        $subject = $useCase->execute($subject);

        return $this->jsonResponse([
            'success' => true,
            'data' => SubjectResource::make($subject)->resolve(),
            'error' => null,
            'meta' => null,
        ]);
    }

    public function update(Subject $subject, UpdateSubjectRequest $request, UpdateSubjectUseCase $useCase): JsonResponse
    {
        $subject = $useCase->execute($subject, $request->toDto());

        return $this->jsonResponse([
            'success' => true,
            'data' => SubjectResource::make($subject)->resolve(),
            'error' => null,
            'meta' => null,
        ]);
    }

    public function destroy(Subject $subject, DeleteSubjectUseCase $useCase): JsonResponse
    {
        $useCase->execute($subject);

        return $this->jsonResponse([
            'success' => true,
            'data' => null,
            'error' => null,
            'meta' => null,
        ], 204);
    }
}
