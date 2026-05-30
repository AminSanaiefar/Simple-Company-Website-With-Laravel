<?php

namespace App\Http\Controllers\contactUs;

use App\Http\Controllers\Controller;
use App\Models\Title;
use App\Models\ContactUsMessage;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    public function ContactUsPage() {
        $title = Title::find(1);
        return view('home.contact-us.contact_us', compact('title'));
    }


    public function SendContactMessage(Request $request) {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255',
            'message' => 'required|string|max:1000',
        ]);

        ContactUsMessage::create($request->only('name', 'email', 'message'));

        $notification = array(
            'message' => 'Your message has been sent!',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    public function ContactUsAllMessages() {
        $messages = ContactUsMessage::latest()->get();
        return view('admin.backend.contactus.all_contact_us_messages', compact('messages'));
    }

    public function ContactUsMessageBlog(Request $request) {
        $request->validate(['id' => 'required|integer|exists:contact_us_messages,id']);
        ContactUsMessage::findOrFail($request->id)->delete();
        return response()->json(['success' => true]);
    }
}
