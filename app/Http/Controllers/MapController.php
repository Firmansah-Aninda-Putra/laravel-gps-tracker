<?php
// File: app/Http/Controllers/MapController.php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;

class MapController extends Controller
{
    public function index()
    {
        $admins = Admin::where('gps_active', true)
            ->select('id', 'name', 'latitude', 'longitude', 'last_updated')
            ->get();
            
        return view('map', compact('admins'));
    }
}
// File: app/Http/Controllers/AdminController.php

namespace App\Http\Controllers;

use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function showLoginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required',
        ]);

        $admin = Admin::where('username', $credentials['username'])->first();

        if ($admin && Hash::check($credentials['password'], $admin->password)) {
            Auth::guard('admin')->login($admin);
            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors([
            'username' => 'Kredensial tidak valid.',
        ]);
    }

    public function dashboard()
    {
        $admin = Auth::guard('admin')->user();
        return view('admin.dashboard', compact('admin'));
    }

    public function updateGPS(Request $request)
    {
        $admin = Auth::guard('admin')->user();
        
        $admin->update([
            'gps_active' => $request->has('gps_active'),
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'last_updated' => now(),
        ]);

        return back()->with('success', 'Status GPS berhasil diperbarui');
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('map');
    }
}