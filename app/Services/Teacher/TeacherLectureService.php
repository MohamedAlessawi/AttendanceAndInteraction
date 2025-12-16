<?php

namespace App\Services\Teacher;

use App\Traits\ApiResponseTrait;
use App\Models\Lecture;
use App\Models\AttendanceHeartbeat;
use Carbon\Carbon;

class TeacherLectureService
{
    use ApiResponseTrait;

    public function start(int $lectureId, $teacher)
    {
        $lecture = Lecture::find($lectureId);
        if (!$lecture) return $this->unifiedResponse(false, 'Lecture not found.', [], [], 404);

        if ($lecture->instructor_id !== $teacher->id) {
            return $this->unifiedResponse(false, 'Not allowed.', [], [], 403);
        }

        $lecture->status = 'running';
        $lecture->save();

        return $this->unifiedResponse(true, 'Lecture started.', $lecture);
    }

    public function end(int $lectureId, $teacher)
    {
        $lecture = Lecture::find($lectureId);
        if (!$lecture) return $this->unifiedResponse(false, 'Lecture not found.', [], [], 404);

        if ($lecture->instructor_id !== $teacher->id) {
            return $this->unifiedResponse(false, 'Not allowed.', [], [], 403);
        }

        $lecture->status = 'ended';
        $lecture->ended_at = Carbon::now();
        $lecture->save();

        return $this->unifiedResponse(true, 'Lecture ended.', $lecture);
    }

    // Live list (Polling أو WebSocket لاحقًا)
    public function liveAttendance(int $lectureId, $teacher)
    {
        $lecture = Lecture::find($lectureId);
        if (!$lecture) return $this->unifiedResponse(false, 'Lecture not found.', [], [], 404);

        if ($lecture->instructor_id !== $teacher->id) {
            return $this->unifiedResponse(false, 'Not allowed.', [], [], 403);
        }

        $rows = AttendanceHeartbeat::where('lecture_id', $lectureId)
            ->with(['student:id,full_name,email'])
            ->orderByDesc('last_seen_at')
            ->get();

        return $this->unifiedResponse(true, 'Live attendance list.', $rows);
    }
}
