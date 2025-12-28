<?php

namespace App\Http\Controllers;

use App\Models\MentoringSession;
use App\Models\SessionFeedback;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeedbackController extends Controller
{
    public function create(MentoringSession $mentoringSession)
    {
        if ($mentoringSession->mentee_id !== Auth::id()) {
            abort(403);
        }
        if ($mentoringSession->status !== 'completed') {
            abort(403);
        }
        if ($mentoringSession->feedback) {
            return redirect()->route('sessions.show', $mentoringSession);
        }

        return view('feedback.create', [
            'session' => $mentoringSession,
        ]);
    }

    public function store(Request $request, MentoringSession $mentoringSession)
    {
        if ($mentoringSession->mentee_id !== Auth::id()) {
            abort(403);
        }
        if ($mentoringSession->status !== 'completed') {
            abort(403);
        }
        if ($mentoringSession->feedback) {
            return redirect()->route('sessions.show', $mentoringSession);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['nullable', 'string'],
            'resolution' => ['required', 'in:yes,partial,no'],
        ]);

        SessionFeedback::create([
            'mentoring_session_id' => $mentoringSession->id,
            'rating' => $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'resolution' => $validated['resolution'],
        ]);

        return redirect()->route('sessions.show', $mentoringSession);
    }
}
