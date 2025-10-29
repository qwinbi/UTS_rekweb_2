<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use App\Models\Package;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'package'])->latest()->get();
        return view('admin.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $users = User::where('role', 'user')->get();
        $packages = Package::all();
        return view('admin.bookings.create', compact('users', 'packages'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'package_id' => 'required',
            'tanggal_booking' => 'required|date',
            'jumlah_orang' => 'required|integer|min:1',
            'status' => 'required',
        ]);

        Booking::create($request->all());
        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil ditambahkan.');
    }

    public function edit(Booking $booking)
    {
        $users = User::where('role', 'user')->get();
        $packages = Package::all();
        return view('admin.bookings.edit', compact('booking', 'users', 'packages'));
    }

    public function update(Request $request, Booking $booking)
    {
        $request->validate([
            'user_id' => 'required',
            'package_id' => 'required',
            'tanggal_booking' => 'required|date',
            'jumlah_orang' => 'required|integer|min:1',
            'status' => 'required',
        ]);

        $booking->update($request->all());
        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil diperbarui.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();
        return redirect()->route('admin.bookings.index')->with('success', 'Booking berhasil dihapus.');
    }
}
