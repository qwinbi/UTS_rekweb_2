<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminDashboardController extends Controller
{
    /**
     * Tampilkan dashboard admin
     */
    public function index()
    {
        // Pastikan hanya admin yang bisa akses
        $user = Auth::user();
        if (!$user || $user->role !== 'admin') {
            return redirect()->route('home')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        // Statistik dasar
        $totalPackages = Package::count();
        $totalUsers = User::where('role', 'user')->count();
        $totalBookings = Booking::count();

        // Analisis: Paket paling sering dipesan
        $mostBookedPackages = Booking::selectRaw('package_id, COUNT(*) as total')
            ->groupBy('package_id')
            ->orderByDesc('total')
            ->with('package')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'user',
            'totalPackages',
            'totalUsers',
            'totalBookings',
            'mostBookedPackages'
        ));
    }
}