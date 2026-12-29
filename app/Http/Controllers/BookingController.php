<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Bus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function store(Request $request, Bus $bus)
    {
        $booking = Booking::firstOrNew(['user_id' => $request->user()->id, 'bus_id' => $bus->id]);

        if ($booking->exists && $booking->status !== Booking::REJECTED) {
            return back()->with('error', 'You already requested this bus.');
        }

        if ($bus->available_seats < 1) {
            return back()->with('error', 'This bus is full.');
        }

        $booking->fill(['status' => Booking::PENDING, 'booking_date' => now()])->save();

        return back()->with('success', 'Request sent. An admin will review it.');
    }

    public function myBookings(Request $request)
    {
        return view('user.bookings', [
            'user' => $request->user(),
            'bookings' => $request->user()->bookings()->with(['bus', 'user'])->latest()->get(),
        ]);
    }

    public function cancel(Request $request, Booking $booking)
    {
        abort_unless($booking->user_id === $request->user()->id, 403);

        DB::transaction(function () use ($booking) {
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);

            if ($booking->status === Booking::APPROVED) {
                $booking->bus()->increment('available_seats');
            }

            $booking->delete();
        });

        return back()->with('success', 'Booking cancelled.');
    }

    public function adminBookings()
    {
        return view('admin.bookings', ['bookings' => $this->withStatus(Booking::PENDING)]);
    }

    public function approvedBookings()
    {
        return view('admin.approvedbookings', ['bookings' => $this->withStatus(Booking::APPROVED)]);
    }

    public function approve(Booking $booking)
    {
        // Lock both rows so two admins cannot give away the same last seat.
        $error = DB::transaction(function () use ($booking) {
            $booking = Booking::lockForUpdate()->findOrFail($booking->id);
            $bus = Bus::lockForUpdate()->findOrFail($booking->bus_id);

            if ($booking->status !== Booking::PENDING) {
                return 'This request was already reviewed.';
            }

            if ($bus->available_seats < 1) {
                return 'No seats left on this bus.';
            }

            $booking->update(['status' => Booking::APPROVED]);
            $bus->decrement('available_seats');

            return null;
        });

        return $error ? back()->with('error', $error) : back()->with('success', 'Booking approved.');
    }

    public function reject(Booking $booking)
    {
        $changed = Booking::whereKey($booking->id)
            ->where('status', Booking::PENDING)
            ->update(['status' => Booking::REJECTED]);

        return $changed
            ? back()->with('success', 'Booking rejected.')
            : back()->with('error', 'This request was already reviewed.');
    }

    private function withStatus(int $status)
    {
        return Booking::with(['bus', 'user'])->where('status', $status)->oldest()->get();
    }
}
