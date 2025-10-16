<?php

namespace App\Http\Controllers\Admin;

use App\Models\TeamMember;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TeamMemberController extends Controller
{

public function index()
{
    $teamMembers = TeamMember::all();
    return view('admin.team-members.index', compact('teamMembers'));
}

public function create()
{
    return view('admin.team-members.create');
}

public function store(Request $request)
{
    $data = $request->only('name', 'role');

    if ($request->hasFile('photo')) {
        $data['photo'] = $request->file('photo')->store('team', 'public');
    }

    TeamMember::create($data);
    return redirect()->route('team-members.index');
}



public function edit(TeamMember $teamMember)
{
    return view('admin.team-members.edit', compact('teamMember'));
}

public function update(Request $request, TeamMember $teamMember)
{
    $data = $request->only('name', 'role');

    if ($request->hasFile('photo')) {
        $data['photo'] = $request->file('photo')->store('team', 'public');
    }

    $teamMember->update($data);
    return redirect()->route('team-members.index');
}


public function destroy(TeamMember $teamMember)
{
    $teamMember->delete();
    return redirect()->route('team-members.index');
}
}
