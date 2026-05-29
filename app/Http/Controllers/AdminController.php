<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\VerificationCodeMail;

class AdminController extends Controller
{
    public function AdminLogout(Request $request) {
        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect(route('login'));
    }

    public function AdminLogin(Request $request) {
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $verificationCode = random_int(100000, 999999);
            session(['verification_code' => $verificationCode, 'user_id' => $user->id]);
            Mail::to($user->email)->send(new VerificationCodeMail($verificationCode));
            Auth::logout();
            return redirect()->route('custom.verification.form')->with('status', 'Verification code has been sent to your email.');
        }
        return redirect()->back()->withErrors(['email' => 'Invalid credentials provided.']);
    }

    public function ShowVerification(Request $request) {
        return view('auth.verify');
    }

    public function VerificationVerify(Request $request) {
        $request->validate(['code' => 'required|numeric']);
        if ($request->code == session('verification_code')) {
            Auth::loginUsingId(session('user_id'));
            session()->forget(['verification_code', 'user_id']);
            return redirect()->route('dashboard');
        }
        return back()->withErrors(['code' => 'Invalid verification code.']);
    }

    public function AdminProfile(Request $request)
    {
        $id = Auth::id();
        $userData = User::find($id);
        return view('admin.admin_profile', compact('userData'));
    }

    public function ProfileUpdate(Request $request)
    {
        $id = Auth::id();
        $data = User::find($id);

        $data->name = $request->name;
        $data->email = $request->email;
        $data->phone = $request->phone;
        $data->address = $request->address;

        $oldPhotoPath = $data->photo;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $fileName = time().'.'.$file->getClientOriginalExtension();
            $file->move(public_path('upload/users_images/'), $fileName);
            $data->photo = $fileName;

            if ($oldPhotoPath && $oldPhotoPath !== $fileName) {
                $this->deleteOldImage($oldPhotoPath);
            }
        }
        $data->save();

        $notification = array(
            'message' => 'Profile updated successfully.',
            'alert-type' => 'success'
        );

        return redirect()->back()->with($notification);
    }

    private function deleteOldImage(string $path): void {
        $fullPath = public_path('upload/users_images/'.$path);
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }
    }

    public function ProfileUpdatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'new_password' => 'required|min:8|max:18',
            'confirm_password' => 'required|same:new_password'
        ]);

        $id = Auth::id();
        $user = Auth::user();

        if (Hash::check($request->old_password, $user->password)) {
            User::whereId($user->id)->update(['password' => Hash::make($request->new_password)]);
            Auth::logout();
            $notification = array(
                'message' => 'Password updated successfully.',
                'alert-type' => 'success'
            );
            return redirect()->route('login')->with($notification);
        } else {
            return redirect()->back()->withErrors(['old_password' => 'Old password is invalid.'])->withInput();
        }
    }
}
