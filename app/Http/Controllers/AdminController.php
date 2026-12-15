<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;

class AdminController extends Controller
{
    // Admin Dashboard with Search and Filters
    public function index(Request $request)
    {
        $query = Booking::query();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('service', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('booking_date', $request->date);
        }

        if (in_array($request->status, ['Pending', 'Approved', 'Rejected'])) {
            $query->where('status', $request->status);
        }

        $bookings = $query->latest()->paginate(10);

        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'Pending')->count();
        $approvedBookings = Booking::where('status', 'Approved')->count();
        $rejectedBookings = Booking::where('status', 'Rejected')->count();

        // Daily Booking Statistics
        $chartLabels = [];
        $chartValues = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);

            $chartLabels[] = $date->format('d M');

            $chartValues[] = Booking::whereDate(
                'booking_date',
                $date->toDateString()
            )->count();
        }

        return view('admin.dashboard', compact(
            'bookings',
            'totalBookings',
            'pendingBookings',
            'approvedBookings',
            'rejectedBookings',
            'chartLabels',
            'chartValues'
        ));
    }

    // Approve or Reject Booking
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Approved,Rejected',
        ]);

        $booking = Booking::findOrFail($id);
        $booking->status = $request->status;
        $booking->save();

        return redirect('/admin')->with(
            'success',
            'Booking status updated successfully!'
        );
    }

    // Update Barber, Seat and Branch
    public function updateBookingDetails(Request $request, $id)
    {
        $request->validate([
            'barber_name' => 'required|string|max:100',
            'seat_number' => 'required|string|max:20',
            'branch_name' => 'required|string|max:150',
        ]);

        $booking = Booking::findOrFail($id);

        $booking->barber_name = $request->barber_name;
        $booking->seat_number = $request->seat_number;
        $booking->branch_name = $request->branch_name;

        $booking->save();

        return redirect('/admin')->with(
            'success',
            'Barber, Seat and Branch details updated successfully!'
        );
    }

    // Verify Booking by QR Code - Admin Only
    public function verifyBooking($id)
    {
        $booking = Booking::findOrFail($id);

        return view('admin.booking-verification', compact('booking'));
    }

    // Delete Booking
    public function deleteBooking($id)
    {
        $booking = Booking::findOrFail($id);
        $booking->delete();

        return redirect('/admin')->with(
            'success',
            'Booking deleted successfully!'
        );
    }

    // Export Bookings to Excel-compatible CSV
    public function exportBookings()
    {
        $bookings = Booking::latest()->get();

        $fileName = 'royal-cuts-bookings.csv';

        return response()->streamDownload(function () use ($bookings) {
            $file = fopen('php://output', 'w');

            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($file, [
                'Booking ID',
                'Customer Name',
                'Phone',
                'Service',
                'Booking Date',
                'Booking Time',
                'Payment Method',
                'Branch',
                'Barber Name',
                'Seat Number',
                'Message',
                'Status'
            ]);

            foreach ($bookings as $booking) {
                fputcsv($file, [
                    $booking->id,
                    $booking->customer_name,
                    $booking->phone,
                    $booking->service,
                    $booking->booking_date,
                    $booking->booking_time,
                    $booking->payment_method,
                    $booking->branch_name,
                    $booking->barber_name,
                    $booking->seat_number,
                    $booking->message,
                    $booking->status
                ]);
            }

            fclose($file);
        }, $fileName);
    }
}
