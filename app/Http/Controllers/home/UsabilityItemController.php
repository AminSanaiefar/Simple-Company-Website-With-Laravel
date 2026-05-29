<?php

namespace App\Http\Controllers\home;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\UsabilityItem;

class UsabilityItemController extends Controller
{
    public function AllUsabilityItems() {
        $usabilityItems = UsabilityItem::latest()->get();
        return view('admin.backend.UsabilityItem.all_usability_item', compact('usabilityItems'));
    }

    public function AddUsabilityItem() {
        return view('admin.backend.UsabilityItem.add_usability_item');
    }

    public function InsertUsabilityItem(Request $request) {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'icon' => 'required',
        ]);

        $iconValidation = FeatureController::validateIconPath($request->icon);
        if ($iconValidation === true) {
            $newFeatureData = $request->only('title', 'description', 'icon');
            UsabilityItem::create($newFeatureData);
            $notification = array(
                'message' => 'Feature Added Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('usability.items.all')->with($notification);
        } else {
            return redirect()->back()->with($iconValidation)->withInput();
        }
    }

    public function EditUsabilityItem($id)
    {
        $usabilityItem = UsabilityItem::findOrFail($id);
        return view('admin.backend.UsabilityItem.edit_usability_item', compact('usabilityItem'));
    }

    public function UpdateUsabilityItem(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric|exists:usability_items',
            'title' => 'required',
            'description' => 'required',
            'icon' => 'required',
        ]);

        $iconValidation = FeatureController::validateIconPath($request->icon);
        if ($iconValidation === true) {
            $feature = UsabilityItem::find($request->id);
            if ($feature) {
                $feature->update($request->only('title', 'description', 'icon'));
                $notification = array(
                    'message' => 'Feature Updated Successfully',
                    'alert-type' => 'success'
                );
                return redirect()->route('usability.items.all')->with($notification);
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

    public function DeleteUsabilityItem(Request $request) {
        $request->validate(['id' => 'required|numeric|exists:usability_items,id']);
        UsabilityItem::findOrFail($request->id)->delete();
        return response()->json(['success' => true]);
    }

    public function EditUsabilityItemFromJS(Request $request, $id) {
        $usability = UsabilityItem::findOrFail($id);
        if ($request->has('title')) {
            $usability->title = $request->title;
        }
        if ($request->has('description')) {
            $usability->description = $request->description;
        }
        $usability->save();
        return response()->json(['success' => true]);
    }
}
