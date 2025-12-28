<?php

namespace App\Http\Controllers;

use App\Models\HelpRequest;
use App\Models\MentoringSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MentorRequestController extends Controller
{
    public function index()
    {
        $requests = HelpRequest::query()
            ->where('mentor_id', Auth::id())
            ->where('status', 'pending')
            ->with(['mentee', 'module'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('mentor.requests', [
            'requests' => $requests,
        ]);
    }

    public function accept(HelpRequest $helpRequest)
    {
        if ($helpRequest->mentor_id !== Auth::id()) {
            abort(403);
        }
        if ($helpRequest->status !== 'pending') {
            return back();
        }

        $helpRequest->status = 'accepted';
        $helpRequest->save();

        MentoringSession::create([
            'help_request_id' => $helpRequest->id,
            'mentee_id' => $helpRequest->mentee_id,
            'mentor_id' => $helpRequest->mentor_id,
            'module_id' => $helpRequest->module_id,
            'scheduled_at' => $helpRequest->proposed_at,
            'type' => $helpRequest->type,
            'status' => 'planned',
        ]);

        return redirect()->route('mentor.requests');
    }

    public function refuse(HelpRequest $helpRequest)
    {
        if ($helpRequest->mentor_id !== Auth::id()) {
            abort(403);
        }
        if ($helpRequest->status !== 'pending') {
            return back();
        }

        $helpRequest->status = 'refused';
        $helpRequest->save();

        return redirect()->route('mentor.requests');
    }
}
