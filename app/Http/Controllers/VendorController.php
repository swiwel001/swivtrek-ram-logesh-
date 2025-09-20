<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Vendor;

class VendorController extends Controller
{
    public function withdraw(Request $request)
    {
        $vendor = \App\Models\Vendor::find(session('vendor_id'));
        if ($vendor && $vendor->wallet_balance > 0) {
            // For demo: set balance to 0 and show success message
            $vendor->wallet_balance = 0;
            $vendor->save();
            return redirect()->route('vendor.wallet')->with('success', 'Withdrawal successful!');
        }
        return redirect()->route('vendor.wallet')->with('error', 'No balance to withdraw.');
    }
    public function profile()
    {
        $vendor = \App\Models\Vendor::find(session('vendor_id'));
        $videos = \App\Models\Video::where('vendor_id', $vendor->id)->withCount('purchases')->get();
        return view('vendor.profile', compact('vendor', 'videos'));
    }

    public function wallet()
    {
        $vendor = \App\Models\Vendor::find(session('vendor_id'));
        return view('vendor.wallet', compact('vendor'));
    }
    public function showRegistrationForm()
    {
        return view('vendor.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:vendors',
            'password' => 'required|string|min:8|confirmed',
        ]);
        $vendor = Vendor::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);
        // Store vendor id in session
        session(['vendor_id' => $vendor->id]);
        return redirect()->route('vendor.login.form')->with('success', 'Registration successful. Please login.');
    }

    public function showLoginForm()
    {
        return view('vendor.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
        $vendor = Vendor::where('email', $request->email)->first();
        if ($vendor && Hash::check($request->password, $vendor->password)) {
            session(['vendor_id' => $vendor->id]);
            return redirect()->route('vendor.profile');
        }
        return back()->withErrors(['email' => 'Invalid credentials.']);
    }
}
