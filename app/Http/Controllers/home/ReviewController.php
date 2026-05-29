<?php

namespace App\Http\Controllers\home;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use Illuminate\Http\Request;
use App\Models\Review;
use App\Http\Controllers\PublicMethods;

class ReviewController extends Controller
{
    public function AllReviews(Request $request){
        $reviews = Review::latest()->get();
        return view('admin.backend.review.all_reviews',compact('reviews'));
    }

    public function AddReviews(Request $request){
        return view('admin.backend.review.add_reviews');
    }

    public function InsertReviews(Request $request){
        $request->validate(
            [
                'name'=>'required',
                'position'=>'required',
                'message'=>'required',
                'image'=>'required'
            ]
        );

        $review = new Review();

        $review->name = $request->name;
        $review->position = $request->position;
        $review->message = $request->message;
        $review->image = PublicMethods::saveImage($request->file('image'), destPath: 'upload/reviews/');
        $review->save();

        $notification = array(
            'message' => 'Review Added Successfully',
            'alert-type' => 'success'
        );

        return redirect()->route('reviews.all')->with($notification);
    }

    public function EditReview(Int $id) {
        $review = Review::find($id);
        if ($review) {
            return view('admin.backend.review.edit_reviews', compact('review'));
        } else {
            $notification = array(
                'message' => 'Review Not Found',
                'alert-type' => 'error'
            );
            return redirect()->route('reviews.all')->with($notification);
        }
    }

    public function UpdateReview(Request $request) {
        $request->validate(
            [
                'id'=>'required|exists:reviews,id|integer',
                'name' => 'required',
                'message' => 'required',
                'position' => 'required',
            ]
        );

        $review = Review::find($request->id);
        if ($review) {
            $review->name = $request->name;
            $review->message = $request->message;
            $review->position = $request->position;
            if ($request->hasFile('image')) {
                $review->image = PublicMethods::saveImage($request->file('image'), destPath:'upload/reviews/');
            }
            $review->save();

            $notification = array(
                'message' => 'Review Updated Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('reviews.all')->with($notification);
        } else {
            $notification = array(
                'message' => 'Review Not Found',
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification);
        }
    }

    public function DeleteReview(Request $request)
    {
        $request->validate(['id' => 'required|numeric|exists:reviews,id']);
        $review = Review::findOrFail($request->id);
        PublicMethods::deleteOldImage($review->image);
        $review->delete();
        return response()->json(['success' => true]);
    }
}
