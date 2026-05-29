<?php

namespace App\Http\Controllers\home;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function AllFaq() {
        $faqs = FAQ::latest()->get();
        return view('admin.backend.faq.all_faqs', compact('faqs'));
    }

    public function AddFaq() {
        return view('admin.backend.faq.add_faq');
    }

    public function InsertFaq(Request $request) {
        $request->validate([
            'question' => 'required',
            'answer' => 'required',
        ]);

        $newFaqData = $request->only('question', 'answer');
        FAQ::create($newFaqData);
        $notification = array(
            'message' => 'FAQ Added Successfully',
            'alert-type' => 'success'
        );
        return redirect()->route('faq.all')->with($notification);
    }

    public function EditFaq($id)
    {
        $faq = FAQ::findOrFail($id);
        return view('admin.backend.faq.edit_faq', compact('faq'));
    }

    public function UpdateFaq(Request $request)
    {
        $request->validate([
            'id' => 'required|numeric|exists:features,id',
            'question' => 'required',
            'answer' => 'required',
        ]);

        $faq = FAQ::find($request->id);
        if ($faq) {
            $faq->update($request->only('question', 'answer'));
            $notification = array(
                'message' => 'FAQ Updated Successfully',
                'alert-type' => 'success'
            );
            return redirect()->route('faq.all')->with($notification);
        } else {
            $notification = array(
                'message' => "faq does not exists",
                'alert-type' => 'error'
            );
            return redirect()->back()->with($notification)->withInput();
        }
    }

    public function DeleteFaq(Request $request) {
        $request->validate(['id' => 'required|numeric|exists:f_a_q_s,id']);
        FAQ::findOrFail($request->id)->delete();
        return response()->json(['success' => true]);
    }

    public function EditFaqJS(Request $request, $id) {
        $faq = FAQ::findOrFail($id);

        if ($request->has('question')) {
            $faq->question = $request->question;
        }
        if ($request->has('answer')) {
            $faq->answer = $request->answer;
        }
        $faq->save();
        return response()->json(['success' => true]);
    }
}
