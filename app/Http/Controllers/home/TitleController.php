<?php

namespace App\Http\Controllers\home;

use App\Http\Controllers\Controller;
use App\Models\Title;
use Illuminate\Http\Request;

class TitleController extends Controller
{
    public function EditTitle(Request $request, $id) {
        $title = Title::findOrFail($id);

        if ($request->has('features')) {
            $title->features = $request->features;
        }
        if ($request->has('reviews')) {
            $title->reviews = $request->reviews;
        }
        if ($request->has('answers')) {
            $title->answers = $request->answers;
        }

        $title->save();
        return response()->json(['success' => true]);
    }
}
