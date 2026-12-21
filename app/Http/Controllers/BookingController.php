<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Doctor;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class BookingController extends Controller
{
    private string $adminPin = '2026';

    // Public customer booking portal
    public function index(Request $request)
    {
        $services = Service::all();
        $doctors = Doctor::where('is_active', true)->get();

        $selectedDate = $request->query('date', date('Y-m-d'));
        $selectedDoctorId = $request->query('doctor_id', $doctors->first()?->id);
        $isClinicOpen = Cache::get('clinic_is_open', true);

        // Fetch already-booked slots for the chosen date AND doctor
        $bookedSlots = Booking::where('booking_date', $selectedDate)
            ->when($selectedDoctorId, function ($query) use ($selectedDoctorId) {
                $query->where('doctor_id', $selectedDoctorId);
            })
            ->pluck('time_slot')
            ->toArray();

        return view('book', compact('services', 'doctors', 'selectedDate', 'selectedDoctorId', 'bookedSlots', 'isClinicOpen'));
    }

    // Save a new customer booking with per-doctor double-booking check
    public function store(Request $request)
    {
        $validated = $request->validate([
            'service_id' => 'required|exists:services,id',
            'doctor_id' => 'required|exists:doctors,id',
            'customer_name' => 'required|string|max:100',
            'customer_phone' => 'required|string|max:30',
            'booking_date' => 'required|date',
            'time_slot' => 'required|string|max:30',
        ]);

        $alreadyTaken = Booking::where('booking_date', $validated['booking_date'])
            ->where('doctor_id', $validated['doctor_id'])
            ->where('time_slot', $validated['time_slot'])
            ->exists();

        if ($alreadyTaken) {
            return back()
                ->withInput()
                ->with('error', 'Sorry! That doctor\'s time slot was just booked. Please pick another slot.');
        }

        Booking::create($validated);

        return redirect('/?date=' . $validated['booking_date'] . '&doctor_id=' . $validated['doctor_id'] . '#booking')
            ->with('success', 'Appointment booked! Our clinic team will confirm via WhatsApp shortly.');
    }

    // Admin PIN gate + Schedule, Service & Doctor Manager
    public function admin()
    {
        if (!session('clinic_admin_unlocked')) {
            return view('admin-login');
        }

        $bookings = Booking::with(['service', 'doctor'])->latest()->get();
        $services = Service::all();
        $doctors = Doctor::all();
        $isClinicOpen = Cache::get('clinic_is_open', true);

        return view('admin', compact('bookings', 'services', 'doctors', 'isClinicOpen'));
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

    // Toggle Clinic Open / Closed status for the day
    public function toggleStatus()
    {
        abort_unless(session('clinic_admin_unlocked'), 403);

        $current = Cache::get('clinic_is_open', true);
        Cache::forever('clinic_is_open', !$current);

        $label = !$current ? 'OPEN' : 'CLOSED';
        return redirect('/admin')->with('success', "Clinic status updated to {$label}.");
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

    // Add a new doctor
    public function storeDoctor(Request $request)
    {
        abort_unless(session('clinic_admin_unlocked'), 403);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'specialty' => 'nullable|string|max:100',
        ]);

        Doctor::create([
            'name' => $validated['name'],
            'specialty' => $validated['specialty'] ?? 'General Practice',
            'is_active' => true,
        ]);

        return redirect('/admin')->with('success', 'New doctor added.');
    }

    // Delete a doctor
    public function destroyDoctor(Doctor $doctor)
    {
        abort_unless(session('clinic_admin_unlocked'), 403);

        $doctor->delete();

        return redirect('/admin')->with('success', 'Doctor removed.');
    }
}