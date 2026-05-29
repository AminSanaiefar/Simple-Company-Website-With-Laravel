<?php

namespace App\Http\Controllers\home;

use App\Http\Controllers\Controller;
use App\Models\Usability;
use Illuminate\Http\Request;

class UsabilityController extends Controller
{
    public function GetUsability() {
        $usability = Usability::find(1);
        return view('admin.backend.usability.edit_usability',compact('usability'));
    }

    public function UpdateUsability(Request $request) {
        $request->validate([
            'id' => 'required|integer|exists:usabilities,id',
            'title' => 'required',
            'description' => 'required',
            'video_link' => 'required',
            'link' => 'required',
            'link_text' => 'required',
            'image' => 'mimes:jpeg,jpg,png'
        ]);

        $usability = Usability::find($request->id);
        if ($request->hasFile('image')) {
            if ($usability->image && file_exists(public_path($usability->image))) {
                unlink(public_path($usability->image));
            }
            $usability->update([
                'title' => $request->title,
                'description' => $request->description,
                'video_link' => $request->video_link,
                'link' => $request->link,
                'link_text' => $request->link_text,
                'image' => $this->saveImage($request->image)
            ]);
        } else {
            $usability->update([
                'title' => $request->title,
                'description' => $request->description,
                'video_link' => $request->video_link,
                'link' => $request->link,
                'link_text' => $request->link_text,
            ]);
        }

        $notification = array(
            'message' => 'Slider Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function EditUsability(Request $request, $id) {
        $usability = Usability::findOrFail($id);
        if ($request->has('title')) {
            $usability->title = $request->title;
        }
        if ($request->has('description')) {
            $usability->description = $request->description;
        }
        $usability->save();
        return response()->json(['success' => true]);
    }

    private function saveImage($image, $maxSize = 2500000) {
        $file = $image;
        $fileType = $file->getClientOriginalExtension();
        $allowedFileTypes = ['jpg', 'png', 'jpeg'];
        if (in_array($fileType, $allowedFileTypes)) {
            if ($file->getSize() < $maxSize) {
                $fileName = hexdec(uniqid()).'.'.$file->getClientOriginalExtension();
                $destPath = 'upload/usability/';
                if ($file->move(public_path($destPath), $fileName)) {
                    return $destPath.$fileName;
                } else {
                    $notification = array(
                        'message' => 'Failed to upload image.',
                        'alert-type' => 'error'
                    );
                    return redirect()->back()->with($notification);
                }
            } else {
                $notification = array(
                    'message' => 'image has to be less than 2.5MB but your image size was:'.$file->getSize(),
                    'alert-type' => 'error'
                );
                return redirect()->back()->with($notification);
            }
        } else {
            $notification = array(
                'message' => 'Image file extension is not supported.\nSupported files are: '. implode(', ', $allowedFileTypes),
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }
    }
}
