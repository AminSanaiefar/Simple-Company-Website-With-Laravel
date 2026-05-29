<?php

namespace App\Http\Controllers\home;

use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    public function GetSlider() {
        $slider = Slider::find(1);
        return view('admin.backend.slider.edit_slider',compact('slider'));
    }

    public function UpdateSlider(Request $request) {
        $request->validate([
            'id' => 'required|integer|exists:sliders,id',
            'image' => 'mimes:jpeg,jpg,png',
            'title' => 'required',
            'text' => 'required',
            'link' => 'required',
            'link_text' => 'required',
        ]);

        if ($request->hasFile('image')) {
            $slider = Slider::find($request->id);
            if (file_exists(public_path($slider->image))) {
                unlink(public_path($slider->image));
            }
            $slider->update([
                'image' => $this->saveImage($request->image),
                'title' => $request->title,
                'text' => $request->text,
                'link' => $request->link,
                'link_text' => $request->link_text
            ]);
        } else {
            Slider::find($request->id)->update([
                'title' => $request->title,
                'text' => $request->text,
                'link' => $request->link,
                'link_text' => $request->link_text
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
                $destPath = 'upload/slider/';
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

    public function EditSlider(Request $request, $id) {
        $slider = Slider::findOrFail($id);
        if ($request->has('title')) {
            $slider->title = $request->title;
        }
        if ($request->has('text')) {
            $slider->text = $request->text;
        }
        $slider->save();
        return response()->json(['success' => true]);
    }
}
