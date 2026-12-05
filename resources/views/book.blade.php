<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedCare Clinic — Online Appointment Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen">
    <nav class="border-b border-slate-800/80 bg-slate-900/60 backdrop-blur px-6 py-4">
        <div class="max-w-5xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-2.5">
                <span class="h-3 w-3 rounded-full bg-emerald-400"></span>
                <span class="font-bold text-lg tracking-tight">MedCare Clinic</span>
            </div>
            <a href="/admin" class="text-xs font-medium text-slate-400 hover:text-emerald-400 border border-slate-800 px-3 py-1.5 rounded-lg transition">
                Admin Dashboard →
            </a>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-5 gap-10">
        <!-- Left: Clinic Services -->
        <div class="lg:col-span-2 space-y-5">
            <div>
                <span class="text-xs uppercase tracking-wider text-emerald-400 font-semibold">24/7 Instant Slot Booking</span>
                <h1 class="text-3xl font-bold mt-1">Book Your Visit in 30 Seconds</h1>
                <p class="text-slate-400 text-sm mt-2">Select a treatment, pick an available slot, and receive instant WhatsApp confirmation.</p>
            </div>

            <div class="space-y-3">
                @foreach($services as $service)
                    <div class="bg-slate-900 border border-slate-800 p-4 rounded-xl">
                        <div class="flex justify-between items-start">
                            <h3 class="font-semibold text-white">{{ $service->name }}</h3>
                            <span class="text-emerald-400 font-bold text-sm">RM {{ number_format($service->price, 2) }}</span>
                        </div>
                        <p class="text-slate-400 text-xs mt-1">{{ $service->description }}</p>
                        <span class="inline-block mt-2 text-[11px] bg-slate-800 text-slate-300 px-2 py-0.5 rounded">
                            ⏱ {{ $service->duration_minutes }} mins
                        </span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Right: Booking Form -->
        <div class="lg:col-span-3">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 md:p-8 shadow-xl">
                <h2 class="text-xl font-bold mb-6">Schedule Appointment</h2>

                @if(session('success'))
                    <div class="mb-6 bg-emerald-500/10 border border-emerald-500/40 text-emerald-300 px-4 py-3 rounded-xl text-sm">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 bg-rose-500/10 border border-rose-500/40 text-rose-300 px-4 py-3 rounded-xl text-sm">
                        {{ session('error') }}
                    </div>
                @endif

                <form action="/book" method="POST" class="space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-slate-400 mb-1.5">Select Treatment / Service</label>
                        <select name="service_id" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500">
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">{{ $service->name }} (RM {{ number_format($service->price, 2) }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-400 mb-1.5">Preferred Date</label>
                            <input type="date" name="booking_date" value="{{ $selectedDate }}" min="{{ date('Y-m-d') }}"
                                onchange="window.location.href='/?date=' + this.value" required
                                class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-400 mb-1.5">Available Time Slot</label>
                            @php
                                $allSlots = ['09:30 AM', '11:00 AM', '02:30 PM', '04:30 PM', '08:00 PM'];
                            @endphp
                            <select name="time_slot" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500">
                                @foreach($allSlots as $slot)
                                    @php $isBooked = in_array($slot, $bookedSlots); @endphp
                                    <option value="{{ $slot }}" {{ $isBooked ? 'disabled' : '' }}>
                                        {{ $slot }} {{ $isBooked ? '(Booked)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-400 mb-1.5">Full Name</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" placeholder="e.g. Aina Sofea" required
                                class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-slate-400 mb-1.5">WhatsApp Number</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" placeholder="e.g. 012-3456789" required
                                class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500">
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-emerald-600 hover:bg-emerald-500 text-white font-semibold py-3.5 rounded-xl transition shadow-lg shadow-emerald-950/50">
                        Confirm Appointment
                    </button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>