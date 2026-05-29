<?php

namespace App\Http\Controllers\home;

use App\Http\Controllers\Controller;
use App\Models\App;
use Illuminate\Http\Request;
use App\Http\Controllers\PublicMethods;

class AppController extends Controller
{
    public function AppEditJS(Request $request, $id) {
        $app = App::findOrFail($id);

        if ($request->has('title')) {
            $app->title = $request->title;
        }
        if ($request->has('description')) {
            $app->description = $request->description;
        }

        if ($request->hasFile('image')) {
            if ($app->image) {
                if (file_exists(public_path($app->image))) {
                    unlink(public_path($app->image));
                }
            }
            $path = $request->file('image');
            $app->image = PublicMethods::saveImage($path, destPath: 'upload/app/');
        }

        $app->save();

        return response()->json([
            'success' => true,
            'image_url' => asset($app->image)
        ]);
    }
}
