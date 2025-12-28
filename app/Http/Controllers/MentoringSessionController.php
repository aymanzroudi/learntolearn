<?php

namespace App\Http\Controllers;

use App\Models\MentoringSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MentoringSessionController extends Controller
{
    public function index()
    {
        $sessions = MentoringSession::query()
            ->where(function ($q) {
                $q->where('mentor_id', Auth::id())
                    ->orWhere('mentee_id', Auth::id());
            })
            ->with(['mentor', 'mentee', 'module', 'feedback'])
            ->orderBy('scheduled_at', 'desc')
            ->get();

        return view('sessions.index', [
            'sessions' => $sessions,
        ]);
    }

    public function show(MentoringSession $mentoringSession)
    {
        if ($mentoringSession->mentor_id !== Auth::id() && $mentoringSession->mentee_id !== Auth::id()) {
            abort(403);
        }

        $mentoringSession->load(['mentor', 'mentee', 'module', 'feedback']);

        return view('sessions.show', [
            'session' => $mentoringSession,
        ]);
    }

    public function complete(Request $request, MentoringSession $mentoringSession)
    {
        if ($mentoringSession->mentor_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'mentor_comment' => ['nullable', 'string'],
        ]);

        if ($mentoringSession->status !== 'completed') {
            $mentoringSession->status = 'completed';
            $mentoringSession->completed_at = now();
            $mentoringSession->mentor_comment = $validated['mentor_comment'] ?? null;
            $mentoringSession->save();

            $profile = Auth::user()->mentorProfile;
            if ($profile) {
                $profile->increment('points', 10);
            }
        }

        return redirect()->route('sessions.show', $mentoringSession);
    }
}
