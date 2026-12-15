<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class BookingController extends Controller
{
    // Save Customer Booking
    public function store(Request $request)
    {
        $request->validate([
            'customer_name' => 'required|string',
            'phone' => 'required|string',
            'service' => 'required|string',
            'booking_date' => 'required|date',
            'booking_time' => 'required',
            'payment_method' => 'required|string',
            'branch_name' => 'required|string',
            'message' => 'nullable|string',
        ]);

        Booking::create([
            'customer_name' => $request->customer_name,
            'phone' => $request->phone,
            'service' => $request->service,
            'booking_date' => $request->booking_date,
            'booking_time' => $request->booking_time,
            'payment_method' => $request->payment_method,
            'branch_name' => $request->branch_name,
            'message' => $request->message,
            'status' => 'Pending',
            'barber_name' => null,
            'seat_number' => null,
        ]);

        session(['customer_booking_phone' => $request->phone]);

        return redirect('/#contact')
            ->with('success', 'Booking successfully submitted!');
    }

    // Check Customer Booking Status
    public function checkStatus(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
        ]);

        session(['customer_booking_phone' => $request->phone]);

        $booking = Booking::where('phone', $request->phone)
            ->latest()
            ->first();

        if (!$booking) {
            return back()->with(
                'status_error',
                'No booking found with this phone number.'
            );
        }

        // Approved booking: check whether admin assigned all details
        if ($booking->status == 'Approved') {

            if (
                $booking->barber_name &&
                $booking->seat_number &&
                $booking->branch_name
            ) {
                return redirect()->route('booking.slip', $booking->id);
            }

            return back()->with(
                'booking_status',
                'Your booking is approved, but barber and seat details are not assigned yet.'
            )->with('booking_status_type', 'Pending');
        }

        if ($booking->status == 'Rejected') {
            $message = 'Sorry, your booking has been rejected.';
        } else {
            $message = 'Your booking is still pending. Please wait for confirmation.';
        }

        return back()->with('booking_status', $message)
            ->with('booking_status_type', $booking->status);
    }

    // Show Customer Booking Slip
    public function showSlip($id)
    {
        $phone = session('customer_booking_phone');

        if (!$phone) {
            return redirect('/#contact')
                ->with('status_error', 'Please check your booking using your phone number.');
        }

        $booking = Booking::where('id', $id)
            ->where('phone', $phone)
            ->firstOrFail();

        if (
            $booking->status != 'Approved' ||
            !$booking->barber_name ||
            !$booking->seat_number
        ) {
            return redirect('/#contact')
                ->with('status_error', 'Booking slip is not available yet.');
        }

        return view('booking-slip', compact('booking'));
    }

    // Live Booking Status for Customer
    public function liveStatus()
    {
        $phone = session('customer_booking_phone');

        if (!$phone) {
            return response()->json([
                'found' => false
            ]);
        }

        $booking = Booking::where('phone', $phone)
            ->latest()
            ->first();

        if (!$booking) {
            return response()->json([
                'found' => false
            ]);
        }

        return response()->json([
            'found' => true,
            'status' => $booking->status,
            'booking_id' => $booking->id
        ]);
    }
}
