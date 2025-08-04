<?php

namespace App\Http\Controllers;

use App\Models\Club;
use App\Models\User;
use Illuminate\Http\Request;

class ClubController extends Controller
{
    // Superadmin check removed for now

    public function index()
    {
        $clubs = Club::with('headCoach')->get();
        $headCoaches = User::where('role', 'admin')->get();
        return view('superadmin.clubs.index', compact('clubs', 'headCoaches'));
    }

    public function create()
    {
        $headCoaches = User::where('role', 'admin')->get();
        return view('superadmin.clubs.create', compact('headCoaches'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'head_coach_id' => 'nullable|exists:users,id',
        ]);
        Club::create($request->only('name', 'head_coach_id'));
        return redirect()->route('clubs.index')->with('success', 'Club created successfully.');
    }

    public function show(Club $club)
    {
        $club->load('headCoach');
        $headCoaches = User::where('role', 'head_coach')->get();
        return view('superadmin.clubs.show', compact('club', 'headCoaches'));
    }

    public function edit(Club $club)
    {
        $headCoaches = User::where('role', 'admin')->get();
        return view('superadmin.clubs.edit', compact('club', 'headCoaches'));
    }

    public function update(Request $request, Club $club)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'head_coach_id' => 'nullable|exists:users,id',
        ]);
        $club->update($request->only('name', 'head_coach_id'));
        return redirect()->route('clubs.index')->with('success', 'Club updated successfully.');
    }

    public function destroy(Club $club)
    {
        $club->delete();
        return redirect()->route('clubs.index')->with('success', 'Club deleted successfully.');
    }
}
