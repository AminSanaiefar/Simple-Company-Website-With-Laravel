<?php

namespace App\Http\Controllers\home;

use App\Http\Controllers\Controller;
use App\Models\Clarify;
use Illuminate\Http\Request;

class ClarifiesController extends Controller
{
    public function GetClarify() {
        $clarify = Clarify::find(1);
        return view('admin.backend.clarify.edit_clarify',compact('clarify'));
    }

    public function UpdateClarify(Request $request) {
        $request->validate([
            'id' => 'required|integer|exists:sliders,id',
            'image' => 'mimes:jpeg,jpg,png',
            'title' => 'required',
            'description' => 'required',
        ]);

        if ($request->hasFile('image')) {
            $clarify = Clarify::find($request->id);
            if (file_exists(public_path($clarify->image))) {
                unlink(public_path($clarify->image));
            }
            $clarify->update([
                'image' => $this->saveImage($request->image),
                'title' => $request->title,
                'description' => $request->description,
            ]);
        } else {
            Clarify::find($request->id)->update([
                'title' => $request->title,
                'description' => $request->description,
            ]);
        }

        $notification = array(
            'message' => 'Slider Updated Successfully',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    private function saveImage($image, $maxSize = 2500000) {
        $file = $image;
        $fileType = $file->getClientOriginalExtension();
        $allowedFileTypes = ['jpg', 'png', 'jpeg'];
        if (in_array($fileType, $allowedFileTypes)) {
            if ($file->getSize() < $maxSize) {
                $fileName = hexdec(uniqid()).'.'.$file->getClientOriginalExtension();
                $destPath = 'upload/clarify/';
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

    public function EditClarify(Request $request, $id) {
        $clarify = Clarify::findOrFail($id);
        if ($request->has('title')) {
            $clarify->title = $request->title;
        }
        if ($request->has('description')) {
            $clarify->description = $request->description;
        }
        $clarify->save();
        return response()->json(['success' => true]);
    }
}
