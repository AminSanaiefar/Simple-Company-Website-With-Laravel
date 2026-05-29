<?php

namespace App\Http\Controllers\contactUs;

use App\Http\Controllers\Controller;
use App\Models\Title;
use Illuminate\Http\Request;

class ContactUsController extends Controller
{
    public function ContactUsPage() {
        $title = Title::find(1);
        return view('home.contact-us.contact_us', compact('title'));
    }
}
