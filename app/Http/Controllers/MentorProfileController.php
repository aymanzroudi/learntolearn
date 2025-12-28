<?php

namespace App\Http\Controllers;

use App\Models\MentorProfile;
use App\Models\Module;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MentorProfileController extends Controller
{
    public function create()
    {
        $user = Auth::user();
        if ($user->mentorProfile) {
            return redirect()->route('dashboard');
        }

        return view('mentor.become', [
            'modules' => Module::query()->orderBy('name')->get(),
            'levels' => ['CP2', 'CI1', 'CI2', 'CI3'],
        ]);
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        if ($user->mentorProfile) {
            return redirect()->route('dashboard');
        }

        $validated = $request->validate([
            'level' => ['required', 'in:CP2,CI1,CI2,CI3'],
            'bio' => ['required', 'string', 'max:200'],
            'module_ids' => ['required', 'array', 'min:1'],
            'module_ids.*' => ['integer', 'exists:modules,id'],
        ]);

        $profile = MentorProfile::create([
            'user_id' => $user->id,
            'level' => $validated['level'],
            'bio' => $validated['bio'],
            'points' => 0,
        ]);

        $profile->modules()->sync($validated['module_ids']);

        return redirect()->route('dashboard');
    }
}
