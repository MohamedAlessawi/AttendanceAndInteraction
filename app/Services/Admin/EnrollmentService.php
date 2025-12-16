<?php

namespace App\Services\Admin;

use App\Traits\ApiResponseTrait;
use App\Repositories\EnrollmentRepository;
use App\Repositories\UserRepository;
use Illuminate\Support\Facades\Validator;

class EnrollmentService
{
    use ApiResponseTrait;

    public function __construct(
        protected EnrollmentRepository $repo,
        protected UserRepository $userRepo
    ) {}

    public function store($request)
    {
        $validated = Validator::make($request->all(), [
            'section_id' => 'required|integer|exists:sections,id',
            'student_id' => 'required|integer|exists:users,id',
        ])->validate();

        $student = $this->userRepo->findByIdAndRole($validated['student_id'], 'student');
        if (!$student) return $this->unifiedResponse(false, 'User must have student role.', [], [], 422);

        $enrollment = $this->repo->create($validated['section_id'], $validated['student_id']);

        return $this->unifiedResponse(true, 'Enrollment created.', $enrollment, [], 201);
    }

    public function index()
    {
        return $this->unifiedResponse(true, 'Enrollments list.', $this->repo->all());
    }

    public function show(int $id)
    {
        $enrollment = $this->repo->find($id);
        if (!$enrollment) return $this->unifiedResponse(false, 'Enrollment not found.', [], [], 404);

        return $this->unifiedResponse(true, 'Enrollment details.', $enrollment);
    }

    public function listBySection(int $sectionId)
    {
        return $this->unifiedResponse(true, 'Section enrollments.', $this->repo->listBySection($sectionId));
    }

    public function destroy(int $id)
    {
        $enrollment = $this->repo->find($id);
        if (!$enrollment) return $this->unifiedResponse(false, 'Enrollment not found.', [], [], 404);

        $this->repo->delete($enrollment);

        return $this->unifiedResponse(true, 'Enrollment deleted.', []);
    }
}

