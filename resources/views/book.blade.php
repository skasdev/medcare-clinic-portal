<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedCare Clinic — 24/7 Online Appointment &amp; Dental Booking</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-900 font-sans antialiased selection:bg-teal-600 selection:text-white">

    @php
        $timeSlots = [
            '09:30 AM',
            '10:30 AM',
            '11:30 AM',
            '02:00 PM',
            '03:30 PM',
            '05:00 PM',
        ];
        $bookedList = $bookedSlots ?? [];
        $availableCount = max(0, count($timeSlots) - count(array_intersect($timeSlots, $bookedList)));
        $defaultService = $services->first();
        $doctorList = $doctors ?? collect();
        $activeDoctorId = old('doctor_id', $selectedDoctorId ?? $doctorList->first()?->id);
        $activeDoctor = $doctorList->firstWhere('id', $activeDoctorId) ?? $doctorList->first();
    @endphp

    <!-- Top Clinical Navbar -->
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-200/80">
        <div class="max-w-6xl mx-auto px-5 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="/" class="flex items-center gap-2.5">
                <span class="h-9 w-9 rounded-xl bg-teal-600 text-white flex items-center justify-center shadow-sm shadow-teal-600/20">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                </span>
                <div>
                    <span class="font-extrabold text-base tracking-tight text-slate-900 block leading-none">
                        MedCare <span class="text-teal-600">Clinic</span>
                    </span>
                    <span class="text-[11px] text-slate-500 font-medium block mt-0.5">General Practice &amp; Dental Care</span>
                </div>
            </a>

            <nav class="hidden md:flex items-center gap-7 text-xs font-semibold text-slate-600">
                <a href="#treatments" class="hover:text-teal-600 transition">Treatments &amp; Rates</a>
                <a href="#booking" class="hover:text-teal-600 transition">Book Appointment</a>
                <a href="#location" class="hover:text-teal-600 transition">Hours &amp; Location</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <a href="#booking"
                   class="hidden sm:inline-flex items-center gap-1.5 bg-teal-600 hover:bg-teal-700 text-white text-xs font-semibold px-4 py-2 rounded-xl transition shadow-sm shadow-teal-600/20">
                    <span>Book Slot</span>
                </a>
                <a href="/admin"
                   class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-700 hover:text-slate-900 bg-slate-100 hover:bg-slate-200/80 border border-slate-200 px-3.5 py-2 rounded-xl transition">
                    <span>Staff Admin</span>
                    <span aria-hidden="true">→</span>
                </a>
            </div>
        </div>
    </header>

    <!-- Flash Alerts -->
    @if (session('success') || session('error') || $errors->any())
        <div class="max-w-6xl mx-auto px-5 sm:px-6 pt-6">
            @if (session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-900 rounded-2xl p-4 flex items-start justify-between gap-3 shadow-sm">
                    <div class="flex items-start gap-3">
                        <span class="h-6 w-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">✓</span>
                        <div>
                            <p class="text-xs font-bold">Appointment Confirmed</p>
                            <p class="text-xs text-emerald-800 mt-0.5">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-xs font-semibold text-emerald-700 hover:text-emerald-950">Dismiss</button>
                </div>
            @endif

            @if (session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-900 rounded-2xl p-4 flex items-start justify-between gap-3 shadow-sm">
                    <div class="flex items-start gap-3">
                        <span class="h-6 w-6 rounded-full bg-rose-600 text-white flex items-center justify-center text-xs font-bold shrink-0 mt-0.5">!</span>
                        <div>
                            <p class="text-xs font-bold">Slot Unavailable</p>
                            <p class="text-xs text-rose-800 mt-0.5">{{ session('error') }}</p>
                        </div>
                    </div>
                    <button onclick="this.parentElement.remove()" class="text-xs font-semibold text-rose-700 hover:text-rose-950">Dismiss</button>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-900 rounded-2xl p-4 text-xs space-y-1">
                    <p class="font-bold">Please check your booking details:</p>
                    <ul class="list-disc list-inside text-rose-800">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    @endif

    <!-- SECTION 1: Hero -->
    <section class="relative overflow-hidden bg-gradient-to-b from-teal-50/80 via-white to-slate-50 border-b border-slate-200/80">
        <div class="max-w-6xl mx-auto px-5 sm:px-6 py-12 sm:py-16 lg:py-20 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">

            <div class="lg:col-span-7 space-y-5">
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900 leading-[1.12]">
                    Skip the Waiting Room. <br class="hidden sm:block">
                    <span class="text-teal-600">Book Your Visit in 30 Seconds.</span>
                </h1>

                <p class="text-slate-600 text-sm sm:text-base max-w-xl leading-relaxed">
                    Real-time doctor, dental, and physiotherapy slot availability with automatic double-booking protection—no phone calls or walk-in queues required.
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="#treatments"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-teal-600 hover:bg-teal-700 text-white text-xs sm:text-sm font-semibold px-6 py-3.5 rounded-xl transition shadow-md shadow-teal-600/20">
                        <span>Browse Treatments</span>
                        <span aria-hidden="true">↓</span>
                    </a>
                    <a href="#booking"
                       class="w-full sm:w-auto inline-flex items-center justify-center bg-white hover:bg-slate-50 border border-slate-300 text-slate-700 text-xs sm:text-sm font-semibold px-6 py-3.5 rounded-xl transition">
                        Jump to Booking Calendar
                    </a>
                </div>

                <div class="pt-4 grid grid-cols-3 gap-4 border-t border-slate-200/80 max-w-lg">
                    <div>
                        <p class="text-sm sm:text-base font-extrabold text-slate-900">MOH Registered</p>
                        <p class="text-[11px] text-slate-500">Certified Medical &amp; Dental</p>
                    </div>
                    <div>
                        <p class="text-sm sm:text-base font-extrabold text-teal-600">Zero Double-Books</p>
                        <p class="text-[11px] text-slate-500">Live Database Slot Lock</p>
                    </div>
                    <div>
                        <p class="text-sm sm:text-base font-extrabold text-slate-900">4.9 ★ Rating</p>
                        <p class="text-[11px] text-slate-500">420+ Klang Valley Patients</p>
                    </div>
                </div>
            </div>

            <!-- Right Column: Live Clinic Status Card -->
            <div class="lg:col-span-5">
                <div class="bg-white border border-slate-200/90 rounded-3xl p-6 shadow-xl shadow-slate-200/50 space-y-5">
                    <div class="flex items-center justify-between gap-3 pb-4 border-b border-slate-100">
                        <div class="flex items-center gap-3">
                            <div class="h-12 w-12 rounded-2xl bg-teal-50 border border-teal-100 text-teal-700 flex items-center justify-center font-extrabold text-sm">
                                DR
                            </div>
                            <div>
                                <p class="text-sm font-bold text-slate-900">
                                    {{ $activeDoctor ? $activeDoctor->name : 'MedCare Doctors' }}
                                </p>
                                <p class="text-xs text-slate-500">
                                    {{ $activeDoctor ? $activeDoctor->specialty : 'GP, Aesthetic Dental & Rehab' }}
                                </p>
                            </div>
                        </div>

                        @if ($isClinicOpen ?? true)
                            <span class="inline-flex items-center gap-1.5 bg-emerald-50 text-emerald-700 border border-emerald-200 text-[11px] font-bold px-2.5 py-1 rounded-full shrink-0">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Open Today
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 bg-rose-50 text-rose-700 border border-rose-200 text-[11px] font-bold px-2.5 py-1 rounded-full shrink-0">
                                <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span>
                                Closed Today
                            </span>
                        @endif
                    </div>

                    <div class="bg-slate-50 border border-slate-200/80 rounded-2xl p-4 space-y-2.5">
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500 font-medium">Selected Schedule Date</span>
                            <span class="font-bold text-slate-900">{{ \Carbon\Carbon::parse($selectedDate)->format('D, d M Y') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500 font-medium">Available Slots Remaining</span>
                            <span class="font-bold text-teal-700">{{ $availableCount }} of {{ count($timeSlots) }} Slots Open</span>
                        </div>
                        <div class="flex items-center justify-between text-xs">
                            <span class="text-slate-500 font-medium">Clinic Operating Hours</span>
                            <span class="font-semibold text-slate-700">9:00 AM – 6:00 PM</span>
                        </div>
                    </div>

                    <div class="flex items-center justify-between gap-3 pt-1">
                        <p class="text-[11px] text-slate-500 leading-snug">
                            Need urgent walk-in advice? Message our reception desk directly.
                        </p>
                        <a href="https://wa.me/60162936779?text=Hi%20MedCare%20Clinic%2C%20I%27d%20like%20to%20enquire%20about%20an%20appointment."
                           target="_blank"
                           class="shrink-0 inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold px-3.5 py-2 rounded-xl transition">
                            <span>WhatsApp Desk</span>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- SECTION 2: Full-Width 3-Column Treatments Grid -->
    <section id="treatments" class="max-w-6xl mx-auto px-5 sm:px-6 py-16 sm:py-20 scroll-mt-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-teal-600">Step 1 • Transparent Pricing</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Clinic Treatments &amp; Rates</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1">Pick a treatment below—we'll automatically scroll you down to lock your preferred time slot.</p>
            </div>
            <span class="inline-flex items-center text-xs font-semibold bg-white border border-slate-200 text-slate-700 px-3.5 py-1.5 rounded-full shadow-2xs shrink-0">
                {{ $services->count() }} Treatments Available
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5" id="service-cards">
            @forelse ($services as $index => $service)
                @php
                    $isSelected = ($oldService = old('service_id')) ? ($oldService == $service->id) : ($index === 0);
                @endphp
                <button type="button"
                        onclick="selectServiceAndScroll({{ $service->id }}, '{{ addslashes($service->name) }}', '{{ number_format($service->price, 2) }}', {{ $service->duration_minutes }}, this)"
                        data-service-id="{{ $service->id }}"
                        class="service-card group flex flex-col justify-between text-left rounded-2xl p-6 border transition-all cursor-pointer h-full {{ $isSelected ? 'bg-teal-50/70 border-teal-600 ring-2 ring-teal-600/15 shadow-md' : 'bg-white border-slate-200 hover:border-teal-500 hover:shadow-md shadow-2xs' }}">
                    <div>
                        <div class="flex items-start justify-between gap-3">
                            <span class="inline-flex items-center gap-1.5 text-[11px] font-semibold bg-slate-100 text-slate-600 px-2.5 py-1 rounded-lg">
                                <svg class="w-3.5 h-3.5 text-teal-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m6-2a10 10 0 11-20 0 10 10 0 0120 0z"/>
                                </svg>
                                {{ $service->duration_minutes }} mins
                            </span>
                            <span class="selected-badge {{ $isSelected ? 'inline-flex' : 'hidden' }} items-center bg-teal-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-full">
                                Selected ✓
                            </span>
                        </div>

                        <h3 class="text-base font-bold text-slate-900 mt-4 group-hover:text-teal-700 transition">
                            {{ $service->name }}
                        </h3>
                        <p class="text-xs text-slate-500 mt-1.5 leading-relaxed">
                            {{ $service->description ?: 'Comprehensive clinical consultation and care.' }}
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                        <span class="text-lg font-extrabold text-teal-700">
                            RM {{ number_format($service->price, 2) }}
                        </span>
                        <span class="text-xs font-bold text-slate-800 group-hover:text-teal-700 transition">
                            Select &amp; Book →
                        </span>
                    </div>
                </button>
            @empty
                <div class="col-span-full bg-white border border-slate-200 rounded-2xl p-8 text-center text-xs text-slate-500">
                    No treatments configured yet. Add treatments from the <a href="/admin" class="text-teal-600 font-semibold underline">Staff Admin Dashboard</a>.
                </div>
            @endforelse
        </div>
    </section>

    <!-- SECTION 3: Centered 2-Column Booking Studio -->
    <section id="booking" class="bg-slate-100/80 border-y border-slate-200/80 py-16 sm:py-20 scroll-mt-16">
        <div class="max-w-6xl mx-auto px-5 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <span class="text-[11px] font-extrabold uppercase tracking-wider text-teal-600">Step 2 • Real-Time Scheduling</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 mt-1">Lock Your Appointment Slot</h2>
                <p class="text-xs sm:text-sm text-slate-500 mt-1.5">No pre-payment required. Pay comfortably at the clinic after your consultation.</p>
            </div>

            <div class="bg-white border border-slate-200/90 rounded-3xl overflow-hidden shadow-xl shadow-slate-200/50 grid grid-cols-1 lg:grid-cols-12">

                <!-- Left Info Panel (4 Columns) -->
                <div class="lg:col-span-4 bg-slate-900 text-white p-7 sm:p-8 flex flex-col justify-between gap-8">
                    <div class="space-y-6">
                        <div>
                            <span class="text-[11px] font-bold uppercase tracking-wider text-teal-400">Your Selection</span>
                            <h3 id="summary-service" class="text-xl font-extrabold text-white mt-1.5">
                                {{ $defaultService ? $defaultService->name : 'Select a treatment' }}
                            </h3>
                            <p class="text-xs text-slate-400 mt-1" id="summary-duration">
                                {{ $defaultService ? $defaultService->duration_minutes . ' mins clinical session' : '' }}
                            </p>
                        </div>

                        <div class="border-t border-slate-800 pt-5 space-y-3 text-xs">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">Estimated Fee</span>
                                <span id="summary-price" class="text-lg font-extrabold text-teal-400">
                                    RM {{ $defaultService ? number_format($defaultService->price, 2) : '0.00' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">Doctor</span>
                                <span id="summary-doctor" class="font-semibold text-white">
                                    {{ $activeDoctor ? $activeDoctor->name : 'Any Available' }}
                                </span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">Selected Date</span>
                                <span class="font-semibold text-white">{{ \Carbon\Carbon::parse($selectedDate)->format('D, d M Y') }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-400">Selected Time</span>
                                <span id="summary-slot" class="font-semibold text-teal-300">
                                    {{ old('time_slot') ? old('time_slot') : 'Choose a slot' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-slate-800 pt-5 space-y-2 text-[11px] text-slate-400">
                        <p class="font-bold text-slate-200">What happens next?</p>
                        <p>1. Your chosen slot is instantly locked for your doctor.</p>
                        <p>2. Our reception confirms via WhatsApp shortly.</p>
                    </div>
                </div>

                <!-- Right Form Panel (8 Columns) -->
                <div class="lg:col-span-8 p-6 sm:p-9">
                    <form action="/book" method="POST" class="space-y-6">
                        @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label for="service_id" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Treatment / Service
                                </label>
                                <select id="service_id"
                                        name="service_id"
                                        onchange="syncServiceFromSelect(this)"
                                        required
                                        class="w-full rounded-xl border border-slate-300 bg-slate-50/70 focus:bg-white px-3.5 py-3 text-xs sm:text-sm font-semibold text-slate-900 focus:outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 transition">
                                    @foreach ($services as $service)
                                        <option value="{{ $service->id }}"
                                                data-name="{{ $service->name }}"
                                                data-price="{{ number_format($service->price, 2) }}"
                                                data-duration="{{ $service->duration_minutes }}"
                                                {{ old('service_id') == $service->id ? 'selected' : '' }}>
                                            {{ $service->name }} (RM {{ number_format($service->price, 2) }})
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="doctor_id" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Preferred Doctor
                                </label>
                                <select id="doctor_id"
                                        name="doctor_id"
                                        onchange="reloadSchedule()"
                                        required
                                        class="w-full rounded-xl border border-slate-300 bg-slate-50/70 focus:bg-white px-3.5 py-3 text-xs sm:text-sm font-semibold text-slate-900 focus:outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 transition">
                                    @forelse ($doctorList as $doctor)
                                        <option value="{{ $doctor->id }}" {{ $activeDoctorId == $doctor->id ? 'selected' : '' }}>
                                            {{ $doctor->name }}
                                        </option>
                                    @empty
                                        <option value="">No doctors available</option>
                                    @endforelse
                                </select>
                            </div>

                            <div>
                                <label for="booking_date" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Appointment Date
                                </label>
                                <input type="date"
                                       id="booking_date"
                                       name="booking_date"
                                       value="{{ old('booking_date', $selectedDate) }}"
                                       min="{{ date('Y-m-d') }}"
                                       onchange="reloadSchedule()"
                                       required
                                       class="w-full rounded-xl border border-slate-300 bg-slate-50/70 focus:bg-white px-3.5 py-3 text-xs sm:text-sm font-semibold text-slate-900 focus:outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 transition">
                            </div>
                        </div>

                        <!-- Visual Time-Slot Selector Grid -->
                        <div>
                            <div class="flex flex-wrap items-center justify-between gap-2 mb-2.5">
                                <label class="block text-xs font-bold text-slate-700">
                                    Select Available Time Slot
                                </label>
                                <div class="flex items-center gap-3 text-[11px] text-slate-500">
                                    <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-teal-600"></span> Selected</span>
                                    <span class="inline-flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-slate-300"></span> Booked</span>
                                </div>
                            </div>

                            <input type="hidden" id="time_slot" name="time_slot" value="{{ old('time_slot') }}" required>

                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-2.5" id="slot-grid">
                                @foreach ($timeSlots as $slot)
                                    @php
                                        $isBooked = in_array($slot, $bookedList);
                                        $isSlotSelected = old('time_slot') === $slot;
                                    @endphp
                                    @if ($isBooked)
                                        <div class="rounded-xl border border-slate-200 bg-slate-100/80 px-3 py-3 text-center opacity-65 cursor-not-allowed select-none">
                                            <span class="text-xs font-bold text-slate-400 line-through block">{{ $slot }}</span>
                                            <span class="text-[10px] font-semibold uppercase tracking-wider text-rose-500 block mt-0.5">Booked</span>
                                        </div>
                                    @else
                                        <button type="button"
                                                onclick="selectTimeSlot('{{ $slot }}', this)"
                                                data-slot="{{ $slot }}"
                                                class="slot-btn rounded-xl border px-3 py-3 text-center transition cursor-pointer {{ $isSlotSelected ? 'bg-teal-600 border-teal-600 text-white shadow-sm' : 'bg-white border-slate-300 hover:border-teal-600 text-slate-800' }}">
                                            <span class="text-xs font-bold block">{{ $slot }}</span>
                                            <span class="slot-sub text-[10px] font-medium block mt-0.5 {{ $isSlotSelected ? 'text-teal-100' : 'text-emerald-600' }}">
                                                {{ $isSlotSelected ? 'Selected ✓' : 'Available' }}
                                            </span>
                                        </button>
                                    @endif
                                @endforeach
                            </div>
                        </div>

                        <!-- Patient Contact Fields -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                            <div>
                                <label for="customer_name" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    Patient Full Name
                                </label>
                                <input type="text"
                                       id="customer_name"
                                       name="customer_name"
                                       value="{{ old('customer_name') }}"
                                       placeholder="e.g. Aina Sofea"
                                       required
                                       class="w-full rounded-xl border border-slate-300 bg-slate-50/70 focus:bg-white px-4 py-3 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 transition">
                            </div>

                            <div>
                                <label for="customer_phone" class="block text-xs font-bold text-slate-700 mb-1.5">
                                    WhatsApp Number
                                </label>
                                <input type="text"
                                       id="customer_phone"
                                       name="customer_phone"
                                       value="{{ old('customer_phone') }}"
                                       placeholder="e.g. 012-3456789"
                                       required
                                       class="w-full rounded-xl border border-slate-300 bg-slate-50/70 focus:bg-white px-4 py-3 text-xs sm:text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:border-teal-600 focus:ring-2 focus:ring-teal-600/15 transition">
                            </div>
                        </div>

                        <button type="submit"
                                class="w-full bg-teal-600 hover:bg-teal-700 active:scale-[0.99] text-white text-sm font-bold py-3.5 px-6 rounded-xl transition shadow-lg shadow-teal-600/20 cursor-pointer">
                            Confirm &amp; Lock Appointment →
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION 4: Hours, Location & Footer -->
    <footer id="location" class="bg-white border-t border-slate-200 scroll-mt-16">
        <div class="max-w-6xl mx-auto px-5 sm:px-6 py-12 grid grid-cols-1 md:grid-cols-3 gap-8 text-xs text-slate-500">
            <div class="space-y-2">
                <p class="text-sm font-extrabold text-slate-900">MedCare <span class="text-teal-600">Clinic</span></p>
                <p class="leading-relaxed">Modern general practice, dental scaling &amp; aesthetic care, and physiotherapy in Selangor with 24/7 online slot locking.</p>
            </div>
            <div class="space-y-1.5">
                <p class="font-bold text-slate-900 text-xs uppercase tracking-wider mb-2">Opening Hours</p>
                <p>Monday – Friday: <strong class="text-slate-700">9:00 AM – 6:00 PM</strong></p>
                <p>Saturday – Sunday: <strong class="text-slate-700">9:30 AM – 5:00 PM</strong></p>
                <p>Public Holidays: <span class="text-slate-400">By Appointment</span></p>
            </div>
            <div class="space-y-1.5">
                <p class="font-bold text-slate-900 text-xs uppercase tracking-wider mb-2">Location &amp; Contact</p>
                <p>Petaling Jaya &amp; Puchong, Selangor</p>
                <p>WhatsApp Desk: <a href="https://wa.me/60162936779" target="_blank" class="text-teal-600 font-semibold hover:underline">+60 16-293 6779</a></p>
                <div class="pt-3 flex items-center gap-4">
                    <a href="/admin" class="font-semibold text-slate-700 hover:text-teal-600 transition">Staff Admin Portal</a>
                    <span>•</span>
                    <span>Powered by <strong class="text-slate-700">SKASDev</strong></span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function reloadSchedule() {
            const date = document.getElementById('booking_date').value;
            const doctorId = document.getElementById('doctor_id').value;
            const params = new URLSearchParams();
            if (date) params.set('date', date);
            if (doctorId) params.set('doctor_id', doctorId);
            window.location.href = '/?' + params.toString() + '#booking';
        }

        function selectService(id, name, price, duration, el) {
            const select = document.getElementById('service_id');
            if (select) select.value = id;

            document.querySelectorAll('.service-card').forEach(card => {
                card.classList.remove('bg-teal-50/70', 'border-teal-600', 'ring-2', 'ring-teal-600/15', 'shadow-md');
                card.classList.add('bg-white', 'border-slate-200', 'shadow-2xs');
                const badge = card.querySelector('.selected-badge');
                if (badge) {
                    badge.classList.add('hidden');
                    badge.classList.remove('inline-flex');
                }
            });

            if (el) {
                el.classList.remove('bg-white', 'border-slate-200', 'shadow-2xs');
                el.classList.add('bg-teal-50/70', 'border-teal-600', 'ring-2', 'ring-teal-600/15', 'shadow-md');
                const badge = el.querySelector('.selected-badge');
                if (badge) {
                    badge.classList.remove('hidden');
                    badge.classList.add('inline-flex');
                }
            }

            document.getElementById('summary-service').textContent = name;
            document.getElementById('summary-price').textContent = 'RM ' + price;
            document.getElementById('summary-duration').textContent = duration + ' mins clinical session';
        }

        function selectServiceAndScroll(id, name, price, duration, el) {
            selectService(id, name, price, duration, el);
            const bookingSection = document.getElementById('booking');
            if (bookingSection) {
                bookingSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        function syncServiceFromSelect(selectEl) {
            const option = selectEl.options[selectEl.selectedIndex];
            if (!option) return;
            const id = selectEl.value;
            const name = option.getAttribute('data-name');
            const price = option.getAttribute('data-price');
            const duration = option.getAttribute('data-duration');
            const matchingCard = document.querySelector(`.service-card[data-service-id="${id}"]`);
            selectService(id, name, price, duration, matchingCard);
        }

        function selectTimeSlot(slot, btn) {
            document.getElementById('time_slot').value = slot;

            document.querySelectorAll('.slot-btn').forEach(item => {
                item.classList.remove('bg-teal-600', 'border-teal-600', 'text-white', 'shadow-sm');
                item.classList.add('bg-white', 'border-slate-300', 'text-slate-800');
                const sub = item.querySelector('.slot-sub');
                if (sub) {
                    sub.textContent = 'Available';
                    sub.classList.remove('text-teal-100');
                    sub.classList.add('text-emerald-600');
                }
            });

            if (btn) {
                btn.classList.remove('bg-white', 'border-slate-300', 'text-slate-800');
                btn.classList.add('bg-teal-600', 'border-teal-600', 'text-white', 'shadow-sm');
                const sub = btn.querySelector('.slot-sub');
                if (sub) {
                    sub.textContent = 'Selected ✓';
                    sub.classList.remove('text-emerald-600');
                    sub.classList.add('text-teal-100');
                }
            }

            document.getElementById('summary-slot').textContent = slot;
        }

        document.addEventListener('DOMContentLoaded', () => {
            const slotInput = document.getElementById('time_slot');
            if (slotInput && !slotInput.value) {
                const firstAvailableBtn = document.querySelector('.slot-btn');
                if (firstAvailableBtn) {
                    selectTimeSlot(firstAvailableBtn.getAttribute('data-slot'), firstAvailableBtn);
                }
            }
        });
    </script>

</body>
</html>