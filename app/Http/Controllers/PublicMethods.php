<?php

namespace App\Http\Controllers;

class PublicMethods
{
    public static function saveImage($image, $maxSize = 2500000, $destPath = 'upload/') {
        $file = $image;
        $fileType = $file->getClientOriginalExtension();
        $allowedFileTypes = ['jpg', 'png', 'jpeg'];
        if (in_array($fileType, $allowedFileTypes)) {
            if ($file->getSize() < $maxSize) {
                $fileName = hexdec(uniqid()).'.'.$file->getClientOriginalExtension();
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

    public static function deleteOldImage(string $path): void {
        $fullPath = public_path($path);
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }
}
