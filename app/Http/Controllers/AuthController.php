<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
class AuthController extends Controller
{
    public function register(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('auth.register');
        }
        $request->validate([
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
            'phone_no'        => 'required|string|max:20',
            'id_number'       => 'required|string|max:50|unique:users,id_number',
            'vehicle_number'  => 'nullable|string|max:20',
        ]);
        $otp = rand(100000, 999999);
        $user = User::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'unique_id' => Str::random(16),
            'otp' => $otp,
            'phone_no'        => $request->phone_no,
            'id_number'      => $request->id_number,
            'vehicle_number' => $request->vehicle_number,
        ]);
        \Mail::html("<h2 style='margin-bottom:10px;'>Smart Resident</h2>
            <p>Hello {$user->first_name},</p>
            <p>Your One-Time Password (OTP) for email verification is:</p>
            <h1 style='letter-spacing:5px;'>$otp</h1>
            <p>This OTP is valid for a limited time. Please do not share it with anyone.</p>
            <p>If you did not request this, you can safely ignore this email.</p>
            <br>
            <p>Regards,<br><strong>Smart Resident Team</strong></p>
            ", function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Smart Resident - Email Verification OTP');
            });
        return redirect()->route('verify.otp.form', $user->id)
            ->with('success', 'OTP sent to your email');
    }
    public function login(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('auth.login');
        }
        $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            $user = Auth::user();
            if ($user->status != 1) {
                Auth::logout();
                return back()->withInput()->with(
                    'error',
                    'Your account has been deactivated. Please contact the administrator for assistance.'
                );
            }
            // ✔ Role-based redirect
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Welcome Admin!');
            }
            if ($user->role === 'staff') {
                return redirect()->route('staff.dashboard')->with('success', 'Welcome Staff!');
            }
            if ($user->role === 'resident') {
                return redirect()->route('resident.dashboard')->with('success', 'Welcome Resident!');
            }
            Auth::logout();
            return redirect('/login')->with('error', 'Invalid role assigned.');
        }
        return back()->withInput()->with('error', 'Invalid credentials');
    }
    public function verifyOtpForm($id)
    {
        return view('auth.verify-otp', compact('id'));
    }
    public function resendOtp(Request $request)
    {
        $user = User::find($request->user_id);
        if (!$user) {
            return back()->with('error', 'User not found');
        }
        $otp = rand(100000, 999999);
        $user->update([
            'otp' => $otp
        ]);
        \Mail::html("<h2 style='margin-bottom:10px;'>Smart Resident</h2>
            <p>Hello {$user->first_name},</p>
            <p>Your One-Time Password (OTP) for email verification is:</p>
            <h1 style='letter-spacing:5px;'>$otp</h1>
            <p>This OTP is valid for a limited time. Please do not share it with anyone.</p>
            <p>If you did not request this, you can safely ignore this email.</p>
            <br>
            <p>Regards,<br><strong>Smart Resident Team</strong></p>
            ", function ($message) use ($user) {
                $message->to($user->email)
                    ->subject('Smart Resident - Email Verification OTP');
            });
        return back()->with('success', 'OTP resent successfully');
    }
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'otp' => 'required'
        ]);
        $user = User::find($request->user_id);
        if (!$user || $user->otp != $request->otp) {
            return back()->with('error', 'Invalid OTP');
        }
        $user->update([
            'is_verified' => 1,
            'otp' => null
        ]);
        Auth::login($user);
        return redirect()->route('resident.dashboard')
            ->with('success', 'Email verified successfully!');
    }
    public function profile(Request $request)
    {
        if ($request->isMethod('get')) {
            $residentCount = User::where('role', 'resident')->count();
            $staffCount = User::where('role', 'staff')->count();
            $user = Auth::user();
            if ($user->role === 'admin') {
                return view('admin.profile', compact('residentCount', 'staffCount'));
            }
            if ($user->role === 'staff') {
                return view('staff.profile', compact('residentCount', 'staffCount'));
            }
            if ($user->role === 'resident') {
                return view('resident.profile', compact('residentCount', 'staffCount'));
            }
            return back()->withInput()->with('error', 'Something wrong!');
        }
        $user = auth()->user();
        $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone_no' => 'nullable|string|max:20',

            'carpark_required' => 'nullable|integer|min:0|max:7',
            'vehicle_numbers'  => 'nullable|array',
            'vehicle_numbers.*'=> 'nullable|string|max:50',
            'carpark_reason'   => 'nullable|string|max:255',
        ]);
        $user->update([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone_no' => $request->phone_no ?? ($user->phone_no ?? null),
            'carpark_required' => $request->carpark_required ?? null,
            'vehicle_numbers' => $request->vehicle_numbers ?? null,
            'carpark_reason' => $request->carpark_reason ?? null,
        ]);
        return back()->with('success', 'Profile updated successfully.');
    }
    // ✔ Update Password
    public function password(Request $request)
    {
        $user = auth()->user();
        $request->validate([
            'current_password' => 'required',
            'password' => 'required|min:8|confirmed',
        ]);
        // Check current password
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->with('error', 'Current password is incorrect.');
        }
        // Update password
        $user->update([
            'password' => Hash::make($request->password),
        ]);
        return back()->with('success', 'Password updated successfully.');
    }
    // Check Email
    public function forgotPassword(Request $request)
    {
        if ($request->isMethod('get')) {
            return view('auth.forgot-password');
        }
        $request->validate([
            'email' => 'required|email'
        ]);
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withInput()->with('error', 'Email not found!');
        }
        return redirect()->route('reset.password', $user->email);
    }
    public function showResetForm($email)
    {
        return view('auth.reset-password', compact('email'));
    }
    // Update Password
    public function updatePassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);
        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->with('error', 'User not found');
        }
        $user->update([
            'password' => Hash::make($request->password),
        ]);
        return redirect()->route('login')->with('success', 'Password updated successfully');
    }
    // LOGOUT
    public function logout()
    {
        Auth::logout();
        return redirect('/login')->with('success', 'You have been logged out successfully.');
    }
}