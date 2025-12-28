<?php

namespace App\Http\Controllers;

use App\Models\MentorProfile;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MentorController extends Controller
{
    public function index(Request $request)
    {
        $moduleId = $request->query('module_id');
        $level = $request->query('level');

        $query = MentorProfile::query()
            ->with(['user', 'modules'])
            ->when($level, fn ($q) => $q->where('level', $level))
            ->when($moduleId, function ($q) use ($moduleId) {
                $q->whereHas('modules', fn ($mq) => $mq->where('modules.id', $moduleId));
            });

        $mentors = $query->get()->map(function (MentorProfile $profile) {
            $mentorUserId = $profile->user_id;

            $sessionsGiven = DB::table('mentoring_sessions')
                ->where('mentor_id', $mentorUserId)
                ->where('status', 'completed')
                ->count();

            $avgRating = DB::table('session_feedback')
                ->join('mentoring_sessions', 'mentoring_sessions.id', '=', 'session_feedback.mentoring_session_id')
                ->where('mentoring_sessions.mentor_id', $mentorUserId)
                ->avg('session_feedback.rating');

            $profile->sessions_given = $sessionsGiven;
            $profile->avg_rating = $avgRating;

            return $profile;
        });

        return view('mentors.index', [
            'mentors' => $mentors,
            'modules' => Module::query()->orderBy('name')->get(),
            'levels' => ['CP2', 'CI1', 'CI2', 'CI3'],
            'selectedModuleId' => $moduleId,
            'selectedLevel' => $level,
        ]);
    }
}
