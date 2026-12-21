<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Schedule — MedCare Clinic</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen p-6 md:p-10">
    <div class="max-w-6xl mx-auto space-y-8">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <div>
                <h1 class="text-2xl font-bold">Clinic Admin Dashboard</h1>
                <p class="text-slate-400 text-sm">Manage appointments, doctors, WhatsApp confirmations, and clinic treatments</p>
            </div>
            <div class="flex flex-wrap items-center gap-3">
                <a href="/" class="text-sm bg-slate-900 hover:bg-slate-800 border border-slate-700 px-4 py-2 rounded-xl transition">
                    ← Public Page
                </a>
                <form action="/admin/lock" method="POST">
                    @csrf
                    <button type="submit" class="text-sm bg-rose-500/10 hover:bg-rose-500/20 text-rose-300 border border-rose-500/30 px-4 py-2 rounded-xl transition">
                        Lock Admin
                    </button>
                </form>

                <form action="/admin/toggle-status" method="POST" class="inline-block">
                    @csrf
                    <button type="submit"
                         class="inline-flex items-center gap-2 text-xs font-bold px-4 py-2 rounded-xl border transition cursor-pointer {{ ($isClinicOpen ?? true) ? 'bg-emerald-50 text-emerald-700 border-emerald-300 hover:bg-emerald-100' : 'bg-rose-50 text-rose-700 border-rose-300 hover:bg-rose-100' }}">
                        <span class="h-2 w-2 rounded-full {{ ($isClinicOpen ?? true) ? 'bg-emerald-500' : 'bg-rose-500' }}"></span>
                        <span>Clinic: {{ ($isClinicOpen ?? true) ? 'OPEN' : 'CLOSED' }}</span>
                    </button>
                </form>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 px-4 py-3 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-500/10 border border-rose-500/40 text-rose-300 px-4 py-3 rounded-xl text-sm">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Appointments Table -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl overflow-x-auto">
            <div class="px-6 py-4 border-b border-slate-800">
                <h2 class="font-semibold text-white">Incoming Patient Bookings</h2>
            </div>
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-800/70 text-slate-400 text-xs uppercase">
                    <tr>
                        <th class="p-4">Patient</th>
                        <th class="p-4">Service</th>
                        <th class="p-4">Doctor</th>
                        <th class="p-4">Date &amp; Slot</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Quick Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800">
                    @forelse($bookings as $booking)
                        <tr>
                            <td class="p-4">
                                <div class="font-semibold text-white">{{ $booking->customer_name }}</div>
                                <div class="text-xs text-slate-400">{{ $booking->customer_phone }}</div>
                            </td>
                            <td class="p-4">
                                <div class="text-slate-200">{{ $booking->service?->name ?? 'Removed Service' }}</div>
                                @if($booking->service)
                                    <div class="text-xs text-emerald-400">RM {{ number_format($booking->service->price, 2) }}</div>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="text-slate-200">{{ $booking->doctor?->name ?? 'Unassigned' }}</div>
                                @if($booking->doctor?->specialty)
                                    <div class="text-xs text-slate-400">{{ $booking->doctor->specialty }}</div>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="font-medium">{{ \Carbon\Carbon::parse($booking->booking_date)->format('d M Y') }}</div>
                                <div class="text-xs text-slate-400">{{ $booking->time_slot }}</div>
                            </td>
                            <td class="p-4">
                                <form action="/admin/bookings/{{ $booking->id }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <select name="status" onchange="this.form.submit()"
                                        class="bg-slate-800 border border-slate-700 rounded-lg px-2.5 py-1.5 text-xs font-medium
                                        {{ $booking->status === 'Confirmed' ? 'text-emerald-400' : ($booking->status === 'Completed' ? 'text-sky-400' : 'text-amber-400') }}">
                                        <option value="Pending" {{ $booking->status === 'Pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="Confirmed" {{ $booking->status === 'Confirmed' ? 'selected' : '' }}>Confirmed</option>
                                        <option value="Completed" {{ $booking->status === 'Completed' ? 'selected' : '' }}>Completed</option>
                                    </select>
                                </form>
                            </td>
                            <td class="p-4">
                                @php
                                    $waPhone = '60' . ltrim(preg_replace('/[^0-9]/', '', $booking->customer_phone), '0');
                                    $serviceName = $booking->service?->name ?? 'appointment';
                                    $doctorPart = $booking->doctor ? " with {$booking->doctor->name}" : '';
                                    $waText = urlencode("Hi {$booking->customer_name}, your {$serviceName} appointment{$doctorPart} at MedCare Clinic on {$booking->booking_date} at {$booking->time_slot} is CONFIRMED.");
                                @endphp
                                <a href="https://wa.me/{{ $waPhone }}?text={{ $waText }}" target="_blank"
                                    class="inline-block bg-emerald-600/20 hover:bg-emerald-600/30 text-emerald-300 border border-emerald-500/30 px-3 py-1.5 rounded-lg text-xs font-medium transition">
                                    WhatsApp Confirm ↗
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-8 text-center text-slate-500">No appointments booked yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Clinic Doctors Manager -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-5">
            <h2 class="font-semibold text-white">Manage Clinic Doctors</h2>

            <form action="/admin/doctors" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-3">
                @csrf
                <input type="text" name="name" placeholder="Doctor Name (e.g. Dr. Hannah Lim)" required
                    class="bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-500">
                <input type="text" name="specialty" placeholder="Specialty (e.g. General Practice)"
                    class="bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-500">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold rounded-xl px-4 py-2.5 text-sm transition">
                    + Add Doctor
                </button>
            </form>

            <div class="divide-y divide-slate-800 border-t border-slate-800 pt-2">
                @forelse($doctors ?? [] as $doctor)
                    <div class="py-3 flex justify-between items-center text-sm">
                        <div>
                            <span class="font-medium text-white">{{ $doctor->name }}</span>
                            <span class="text-slate-400 text-xs ml-2">({{ $doctor->specialty ?? 'General Practice' }})</span>
                        </div>
                        <form action="/admin/doctors/{{ $doctor->id }}" method="POST" onsubmit="return confirm('Remove this doctor?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-rose-400 hover:text-rose-300">Delete</button>
                        </form>
                    </div>
                @empty
                    <div class="py-4 text-center text-xs text-slate-500">No doctors added yet. Add at least one doctor above so patients can book slots.</div>
                @endforelse
            </div>
        </div>

        <!-- Clinic Treatments & Pricing Manager -->
        <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 space-y-5">
            <h2 class="font-semibold text-white">Manage Clinic Treatments &amp; Pricing</h2>

            <form action="/admin/services" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-3">
                @csrf
                <input type="text" name="name" placeholder="Treatment Name" required
                    class="bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-500">
                <input type="text" name="description" placeholder="Short description"
                    class="bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-500">
                <input type="number" name="duration_minutes" placeholder="Mins (e.g. 30)" value="30" required
                    class="bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-500">
                <input type="number" step="0.01" name="price" placeholder="Price (RM)" required
                    class="bg-slate-800 border border-slate-700 rounded-xl px-3.5 py-2.5 text-sm focus:outline-none focus:border-emerald-500">
                <button type="submit" class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold rounded-xl px-4 py-2.5 text-sm transition">
                    + Add Service
                </button>
            </form>

            <div class="divide-y divide-slate-800 border-t border-slate-800 pt-2">
                @foreach($services as $service)
                    <div class="py-3 flex justify-between items-center text-sm">
                        <div>
                            <span class="font-medium text-white">{{ $service->name }}</span>
                            <span class="text-slate-400 text-xs ml-2">({{ $service->duration_minutes }} mins • RM {{ number_format($service->price, 2) }})</span>
                        </div>
                        <form action="/admin/services/{{ $service->id }}" method="POST" onsubmit="return confirm('Delete this treatment?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-xs text-rose-400 hover:text-rose-300">Delete</button>
                        </form>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</body>
</html>