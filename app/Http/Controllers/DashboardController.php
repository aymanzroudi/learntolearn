<?php

namespace App\Http\Controllers;

use App\Models\MentoringSession;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $mentorProfile = $user->mentorProfile;

        $mentorStats = null;
        if ($mentorProfile) {
            $mentorStats = [
                'sessions_given' => MentoringSession::query()
                    ->where('mentor_id', $user->id)
                    ->where('status', 'completed')
                    ->count(),
                'avg_rating' => DB::table('session_feedback')
                    ->join('mentoring_sessions', 'mentoring_sessions.id', '=', 'session_feedback.mentoring_session_id')
                    ->where('mentoring_sessions.mentor_id', $user->id)
                    ->avg('session_feedback.rating'),
                'points' => $mentorProfile->points,
            ];
        }

        $menteeStats = [
            'sessions_followed' => MentoringSession::query()
                ->where('mentee_id', $user->id)
                ->where('status', 'completed')
                ->count(),
            'sessions_by_module' => MentoringSession::query()
                ->selectRaw('module_id, COUNT(*) as total')
                ->where('mentee_id', $user->id)
                ->groupBy('module_id')
                ->with('module')
                ->get(),
        ];

        return view('dashboard', [
            'mentorProfile' => $mentorProfile,
            'mentorStats' => $mentorStats,
            'menteeStats' => $menteeStats,
        ]);
    }
}
