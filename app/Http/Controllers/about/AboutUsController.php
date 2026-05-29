<?php

namespace App\Http\Controllers\about;

use App\Http\Controllers\Controller;
use App\Http\Controllers\PublicMethods;
use App\Models\AboutUs;
use App\Models\Team;
use App\Models\Title;
use Illuminate\Http\Request;

class AboutUsController extends Controller
{
    public function AboutUs() {
        $about = AboutUs::find(1);
        $teamMembers = Team::all();
        $title = Title::find(1);
        return view('home.about-us.about-us', compact('teamMembers', 'title', 'about'));
    }

    public function AboutUsGet()
    {
        $about = AboutUs::find(1);
        return view('admin.backend.about.about-get', compact('about'));
    }

    public function UpdateAbout(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric|exists:about_us,id',
            'title' => 'required',
            'description' => 'required',
            'image' => 'mimes:jpeg,jpg,png'
        ]);

        $about = AboutUs::find($request->id);

        if ($request->hasFile('image')) {
            PublicMethods::deleteOldImage($about->image);
            $about->update($request->only('title', 'description') + ['image' => PublicMethods::saveImage($request->file('image'), destPath: 'upload/about/')]);
        } else {
            $about->update($request->only('title', 'description'));
        }

        $notification = array(
            'message' => 'About title updated successfully.',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }
}
