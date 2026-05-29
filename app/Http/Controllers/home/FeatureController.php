<?php

namespace App\Http\Controllers\home;

use App\Http\Controllers\Controller;
use App\Models\Features;
use Illuminate\Http\Request;

class FeatureController extends Controller
{
    public function AllFeatures() {
        $features = Features::latest()->get();
        return view('admin.backend.features.all_features', compact('features'));
    }

    public function AddFeatures() {
        return view('admin.backend.features.add_feature');
    }

    public function InsertFeatures(Request $request) {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'icon' => 'required',
        ]);

        $iconValidation = $this->validateIconPath($request->icon);
        if ($iconValidation === true) {
            $newFeatureData = $request->only('title', 'description', 'icon');
            Features::create($newFeatureData);
            $notification = array(
                'message' => 'Feature Added Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('features.all')->with($notification);
        } else {
            return redirect()->back()->with($iconValidation);
        }
    }

    public function EditFeatures($id)
    {
        $feature = Features::findOrFail($id);
        return view('admin.backend.features.edit_feature', compact('feature'));
    }

    public function UpdateFeatures(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric|exists:features,id',
            'title' => 'required',
            'description' => 'required',
            'icon' => 'required',
        ]);

        $iconValidation = $this->validateIconPath($request->icon);
        if ($iconValidation === true) {
            $feature = Features::find($request->id);
            if ($feature) {
                $feature->update($request->only('title', 'description', 'icon'));
                $notification = array(
                    'message' => 'Feature Updated Successfully',
                    'alert-type' => 'success'
                );
                return redirect()->route('features.all')->with($notification);
            } else {
                $notification = array(
                    'message' => "Feature does not exists",
                    'alert-type' => 'error'
                );
                return redirect()->back()->with($notification)->withInput();
            }
        } else {
            return redirect()->back()->with($iconValidation)->withInput();
        }
    }

    public static function validateIconPath($iconName) : true | array
    {
        $path = public_path('frontend/assets/images/v1/' . $iconName);
        $allowedExtensions = ['svg'];
        if (in_array(pathinfo($path, PATHINFO_EXTENSION), $allowedExtensions)) {
            if (file_exists($path)) {
                return true;
            } else {
                return array(
                    'message' => "Icon does not exists",
                    'alert-type' => 'error'
                );
            }
        } else {
            return array(
                'message' => "File is not of type: ". implode(", ", $allowedExtensions),
                'alert-type' => 'error'
            );
        }
    }

    public function DeleteFeatures(Request $request) {
        $request->validate(['id' => 'required|numeric|exists:features,id']);
        Features::findOrFail($request->id)->delete();
        return response()->json(['success' => true]);
    }
}
