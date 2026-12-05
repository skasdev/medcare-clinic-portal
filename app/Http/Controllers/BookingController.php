<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Service;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    private string $adminPin = '2026';

    // Public customer booking portal
    public function index(Request $request)
    {
        $services = Service::all();
        $selectedDate = $request->query('date', date('Y-m-d'));

        // Fetch already-booked slots for the chosen date (excluding cancelled/completed if needed)
        $bookedSlots = Booking::where('booking_date', $selectedDate)
            ->pluck('time_slot')
            ->toArray();

        return view('book', compact('services', 'selectedDate', 'bookedSlots'));
    }

    // Save a new customer booking with double-booking check
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:30',
            'booking_date' => 'required|date',
            'time_slot' => 'required|string|max:30',
        ]);

        $alreadyTaken = Booking::where('booking_date', $validated['booking_date'])
            ->where('time_slot', $validated['time_slot'])
            ->exists();

        if ($alreadyTaken) {
            return back()
                ->withInput()
                ->with('error', 'Sorry! That time slot was just booked. Please pick another slot.');
        }

        Booking::create($validated);

        return redirect('/?date=' . $validated['booking_date'])
            ->with('success', 'Appointment booked! Our clinic team will confirm via WhatsApp shortly.');
    }

    // Admin PIN gate + Schedule & Service Manager
    public function admin()
    {
        if (!session('clinic_admin_unlocked')) {
            return view('admin-login');
        }

        $bookings = Booking::with('service')->latest()->get();
        $services = Service::all();

        return view('admin', compact('bookings', 'services'));
    }

    // Verify Admin PIN
    public function verifyPin(Request $request)
    {
        if ($request->input('pin') === $this->adminPin) {
            session(['clinic_admin_unlocked' => true]);
            return redirect('/admin');
        }

        return back()->with('error', 'Incorrect Admin PIN.');
    }

    // Lock Admin Dashboard
    public function lockAdmin()
    {
        session()->forget('clinic_admin_unlocked');
        return redirect('/admin');
    }

    // Admin status toggle
    public function updateStatus(Request $request, Booking $booking)
    {
        abort_unless(session('clinic_admin_unlocked'), 403);

        $request->validate(['status' => 'required|in:Pending,Confirmed,Completed']);
        $booking->update(['status' => $request->status]);

        return redirect('/admin')->with('success', 'Booking status updated.');
    }

    // Add a new clinic treatment/service
    public function storeService(Request $request)
    {
        abort_unless(session('clinic_admin_unlocked'), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:200',
            'duration_minutes' => 'required|integer|min:5|max:240',
            'price' => 'required|numeric|min:0',
        ]);

        Service::create($validated);

        return redirect('/admin')->with('success', 'New treatment added to public booking page.');
    }

    // Delete a clinic treatment/service
    public function destroyService(Service $service)
    {
        abort_unless(session('clinic_admin_unlocked'), 403);

        $service->delete();

        return redirect('/admin')->with('success', 'Treatment removed.');
    }
}