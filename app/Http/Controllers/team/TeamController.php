<?php

namespace App\Http\Controllers\team;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicMethods;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    public function OurTeam() {
        $teamMembers = Team::all();
        return view('home.team.our_team', compact('teamMembers'));
    }

    public function AllTeamMembers() {
        $teamMembers = Team::all();
        return view('admin.backend.team.all_team_members', compact('teamMembers'));
    }

    public function AddTeamMember() {
        return view('admin.backend.team.add_team_member');
    }

    public function InsertTeamMember(Request $request) {
        $request->validate([
            'name' => 'required',
            'position' => 'required',
            'image' => 'required|mimes:jpg,jpeg,png',
        ]);

        Team::create(
            $request->only('name', 'position')
            + ['image' => PublicMethods::saveImage($request->file('image'), destPath: 'upload/team/')]
        );

        $notification = array(
            'message' => 'Team Member Added Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('team.all')->with($notification);
    }

    public function EditTeamMember($id) {
        $teamMember = Team::findOrFail($id);
        return view('admin.backend.team.edit_team_member', compact('teamMember'));
    }

    public function UpdateTeamMember(Request $request) {
        $request->validate([
            'id' => 'required|numeric:|exists:teams,id',
            'name' => 'required',
            'position' => 'required',
            'image' => 'mimes:jpg,jpeg,png',
        ]);

        $teamMember = Team::findOrFail($request->id);
        PublicMethods::deleteOldImage($teamMember->image);
        $teamMember->update(
            $request->only('name', 'position') + ['image' => PublicMethods::saveImage($request->file('image'), destPath: 'upload/team/')]
        );

        $notification = array('message' => 'Team Member Updated Successfully', 'alert-type' => 'success');
        return redirect()->route('team.all')->with($notification);
    }

    public function DeleteTeamMember(Request $request) {
        $request->validate(['id' => 'required|numeric|exists:teams,id']);
        $teamMember = Team::findOrFail($request->id);
        PublicMethods::deleteOldImage($teamMember->image);
        $teamMember->delete();
        return response()->json(['success' => true]);
    }
}
