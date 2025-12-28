<?php

namespace App\Http\Controllers;

use App\Models\HelpRequest;
use App\Models\Module;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HelpRequestController extends Controller
{
    public function create(User $mentor)
    {
        if (Auth::id() === $mentor->id) {
            abort(403);
        }

        if (! $mentor->mentorProfile) {
            abort(404);
        }

        return view('help_requests.create', [
            'mentor' => $mentor,
            'modules' => $mentor->mentorProfile->modules()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, User $mentor)
    {
        if (Auth::id() === $mentor->id) {
            abort(403);
        }

        if (! $mentor->mentorProfile) {
            abort(404);
        }

        $validated = $request->validate([
            'module_id' => ['required', 'integer', 'exists:modules,id'],
            'difficulty_description' => ['required', 'string', 'min:20'],
            'proposed_at' => ['required', 'date'],
            'type' => ['required', 'in:online,presential'],
        ]);

        $allowedModuleIds = $mentor->mentorProfile->modules()->pluck('modules.id')->all();
        if (! in_array((int) $validated['module_id'], array_map('intval', $allowedModuleIds), true)) {
            return back()->withErrors([
                'module_id' => 'Ce mentor ne propose pas ce module.',
            ])->withInput();
        }

        HelpRequest::create([
            'mentee_id' => Auth::id(),
            'mentor_id' => $mentor->id,
            'module_id' => $validated['module_id'],
            'difficulty_description' => $validated['difficulty_description'],
            'proposed_at' => $validated['proposed_at'],
            'type' => $validated['type'],
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard');
    }
}
