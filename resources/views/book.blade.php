<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedCare Clinic — Online Appointment Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @keyframes kenburns {
            0% { transform: scale(1); }
            50% { transform: scale(1.08); }
            100% { transform: scale(1); }
        }
        .animate-kenburns {
            animation: kenburns 18s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen relative">

    <!-- Top Sticky Navigation -->
    <nav class="sticky top-0 z-40 border-b border-slate-800/80 bg-slate-950/85 backdrop-blur-md px-6 py-4">
        <div class="max-w-6xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-2.5">
                <span class="h-3 w-3 rounded-full bg-emerald-400 animate-pulse"></span>
                <span class="font-bold text-lg tracking-tight">MedCare <span class="text-emerald-400">Clinic</span></span>
            </div>
            <div class="hidden md:flex items-center gap-6 text-xs font-medium text-slate-300">
                <a href="#services" class="hover:text-emerald-400 transition">Treatments</a>
                <a href="#booking-section" class="hover:text-emerald-400 transition">Book Slot</a>
            </div>
            <a href="/admin" class="text-xs font-medium text-slate-300 hover:text-emerald-400 bg-slate-900 border border-slate-700 px-3.5 py-2 rounded-lg transition">
                Admin Dashboard →
            </a>
        </div>
    </nav>

    <!-- Floating Right-Edge Quick-Action Dock (Inspired by Prince Court) -->
    <div class="hidden lg:flex fixed right-0 top-1/2 -translate-y-1/2 z-40 flex-col gap-1.5">
        <a href="#booking-section" class="group flex items-center gap-3 bg-emerald-600 hover:bg-emerald-500 text-white px-3.5 py-3 rounded-l-xl shadow-lg transition">
            <span class="text-base">📅</span>
            <span class="text-xs font-semibold">Book Slot</span>
        </a>
        <a href="#services" class="flex items-center gap-3 bg-slate-900/95 hover:bg-slate-800 text-slate-200 border border-r-0 border-slate-700 px-3.5 py-3 rounded-l-xl shadow-lg transition">
            <span class="text-base">🩺</span>
            <span class="text-xs font-semibold">Treatments</span>
        </a>
        <a href="https://wa.me/60123456789?text=Hi%20MedCare%20Clinic,%20I%20would%20like%20to%20enquire%20about%20an%20appointment." target="_blank"
            class="flex items-center gap-3 bg-slate-900/95 hover:bg-slate-800 text-emerald-400 border border-r-0 border-slate-700 px-3.5 py-3 rounded-l-xl shadow-lg transition">
            <span class="text-base">💬</span>
            <span class="text-xs font-semibold">Enquiry</span>
        </a>
    </div>

    <!-- Floating Bottom-Right WhatsApp Button (Inspired by Aoikumo) -->
    <a href="https://wa.me/60123456789?text=Hi%20MedCare%20Clinic,%20I%20need%20help%20booking%20a%20slot." target="_blank"
        title="Chat on WhatsApp"
        class="fixed bottom-6 right-6 z-40 h-13 w-13 p-3.5 rounded-full bg-emerald-500 hover:bg-emerald-400 text-slate-950 shadow-xl shadow-emerald-950/60 flex items-center justify-center transition transform hover:scale-105">
        <svg class="w-6 h-6 fill-current" viewBox="0 0 24 24"><path d="M12.031 6.172c-3.181 0-5.767 2.586-5.768 5.766-.001 1.298.38 2.27 1.019 3.287l-.582 2.128 2.182-.573c.978.58 1.911.928 3.145.929 3.178 0 5.767-2.587 5.768-5.766.001-3.187-2.575-5.77-5.764-5.771zm3.392 8.244c-.144.405-.837.774-1.17.824-.299.045-.677.063-1.092-.069-.252-.08-.575-.187-.988-.365-1.739-.751-2.874-2.502-2.961-2.617-.087-.116-.708-.94-.708-1.793s.448-1.273.607-1.446c.159-.173.346-.217.462-.217l.332.006c.106.005.249-.04.39.298.144.347.491 1.2.534 1.287.043.087.072.188.014.304-.058.116-.087.188-.173.289l-.26.304c-.087.086-.177.18-.076.354.101.174.449.741.964 1.201.662.591 1.221.774 1.394.86s.274.072.376-.043c.101-.116.433-.506.549-.68.116-.173.231-.145.39-.087s1.011.477 1.184.564.289.13.332.202c.045.072.045.419-.1.824z"/></svg>
    </a>

    <!-- Auto-Sliding Motion Hero Banner -->
    <section class="relative overflow-hidden border-b border-slate-800/80 min-h-[380px] flex items-center">
<!-- Looping Video Hero Background -->
     <div class="absolute inset-0 z-0 overflow-hidden bg-slate-900">
         <video autoplay muted loop playsinline class="w-full h-full object-cover opacity-75">
             <source src="{{ asset('videos/clinic-hero.mp4') }}" type="video/mp4">
         </video>
         <div class="absolute inset-0 bg-gradient-to-r from-slate-950/85 via-slate-950/50 to-slate-950/30"></div>
     </div>

        <!-- Carousel Slides Container -->
        <div class="relative z-10 max-w-6xl mx-auto px-6 py-14 w-full">
            <div id="hero-slides" class="relative">
                <!-- Slide 1 -->
                <div class="hero-slide transition-all duration-500">
                    <span class="inline-block text-xs uppercase tracking-wider text-emerald-400 font-semibold bg-emerald-500/10 border border-emerald-500/20 px-3 py-1 rounded-full">
                        24/7 Smart Clinic Portal
                    </span>
                    <h1 class="text-3xl md:text-5xl font-bold mt-4 max-w-2xl leading-tight">
                        Skip the Waiting Room. <span class="text-emerald-400">Book Your Visit in 30 Seconds.</span>
                    </h1>
                    <p class="text-slate-300 text-sm md:text-base mt-3 max-w-xl">
                        Real-time doctor and dental slot availability with instant WhatsApp appointment confirmation—no phone calls required.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="#booking-section" class="bg-emerald-600 hover:bg-emerald-500 text-white font-semibold text-sm px-6 py-3 rounded-xl transition shadow-lg shadow-emerald-950/50">
                            Book Appointment Now ↓
                        </a>
                        <a href="#services" class="bg-slate-900/90 hover:bg-slate-800 border border-slate-700 text-slate-200 font-medium text-sm px-5 py-3 rounded-xl transition">
                            View Treatments & Rates
                        </a>
                    </div>
                </div>

                <!-- Slide 2 -->
                <div class="hero-slide hidden transition-all duration-500">
                    <span class="inline-block text-xs uppercase tracking-wider text-sky-400 font-semibold bg-sky-500/10 border border-sky-500/20 px-3 py-1 rounded-full">
                        Zero Double-Booking Guarantee
                    </span>
                    <h1 class="text-3xl md:text-5xl font-bold mt-4 max-w-2xl leading-tight">
                        Live Slot Locking & <span class="text-sky-400">Instant WhatsApp Alerts.</span>
                    </h1>
                    <p class="text-slate-300 text-sm md:text-base mt-3 max-w-xl">
                        Pick your preferred date to see live open time slots immediately. Once reserved, your slot is locked exclusively for you.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="#booking-section" class="bg-sky-600 hover:bg-sky-500 text-white font-semibold text-sm px-6 py-3 rounded-xl transition">
                            Check Today's Slots ↓
                        </a>
                    </div>
                </div>

                <!-- Slide 3 -->
                <div class="hero-slide hidden transition-all duration-500">
                    <span class="inline-block text-xs uppercase tracking-wider text-amber-400 font-semibold bg-amber-500/10 border border-amber-500/20 px-3 py-1 rounded-full">
                        Transparent Pricing • No Hidden Fees
                    </span>
                    <h1 class="text-3xl md:text-5xl font-bold mt-4 max-w-2xl leading-tight">
                        General Health, Dental & <span class="text-amber-400">Physiotherapy Care.</span>
                    </h1>
                    <p class="text-slate-300 text-sm md:text-base mt-3 max-w-xl">
                        Compare treatment durations and upfront RM rates before you book, managed by experienced Malaysian practitioners.
                    </p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="#services" class="bg-amber-500 hover:bg-amber-400 text-slate-950 font-semibold text-sm px-6 py-3 rounded-xl transition">
                            Explore Services ↓
                        </a>
                    </div>
                </div>
            </div>

            <!-- Carousel Controls & Dots -->
            <div class="mt-8 flex items-center gap-4">
                <button type="button" onclick="prevSlide()" class="h-8 w-8 rounded-full bg-slate-900/90 hover:bg-slate-800 border border-slate-700 text-slate-300 flex items-center justify-center text-xs transition">
                    ‹
                </button>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="goToSlide(0)" class="hero-dot h-2 w-6 rounded-full bg-emerald-400 transition-all"></button>
                    <button type="button" onclick="goToSlide(1)" class="hero-dot h-2 w-2 rounded-full bg-slate-600 transition-all"></button>
                    <button type="button" onclick="goToSlide(2)" class="hero-dot h-2 w-2 rounded-full bg-slate-600 transition-all"></button>
                </div>
                <button type="button" onclick="nextSlide()" class="h-8 w-8 rounded-full bg-slate-900/90 hover:bg-slate-800 border border-slate-700 text-slate-300 flex items-center justify-center text-xs transition">
                    ›
                </button>
            </div>
        </div>
    </section>

    <!-- Main Content: Services + Interactive Booking Form -->
    <main id="booking-section" class="max-w-6xl mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-5 gap-10">
        <!-- Left: Clickable Clinic Services -->
        <div id="services" class="lg:col-span-2 space-y-5">
            <div>
                <span class="text-xs uppercase tracking-wider text-emerald-400 font-semibold">Step 1 • Choose Treatment</span>
                <h2 class="text-2xl font-bold mt-1">Clinic Services</h2>
                <p class="text-slate-400 text-xs mt-1">Click any treatment card below to pre-select it in the booking form.</p>
            </div>

            <div class="space-y-3">
                @foreach($services as $service)
                    <div onclick="selectService({{ $service->id }})"
                        class="cursor-pointer group bg-slate-900 hover:bg-slate-800/80 border border-slate-800 hover:border-emerald-500/50 p-4 rounded-xl transition">
                        <div class="flex justify-between items-start">
                            <h3 class="font-semibold text-white group-hover:text-emerald-400 transition">{{ $service->name }}</h3>
                            <span class="text-emerald-400 font-bold text-sm">RM {{ number_format($service->price, 2) }}</span>
                        </div>
                        <p class="text-slate-400 text-xs mt-1">{{ $service->description }}</p>
                        <div class="mt-2.5 flex justify-between items-center">
                            <span class="text-[11px] bg-slate-800 text-slate-300 px-2 py-0.5 rounded">
                                ⏱ {{ $service->duration_minutes }} mins
                            </span>
                            <span class="text-[11px] text-emerald-400 opacity-0 group-hover:opacity-100 transition">
                                Select treatment →
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Right: Booking Form -->
        <div class="lg:col-span-3">
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6 md:p-8 shadow-xl">
                <span class="text-xs uppercase tracking-wider text-emerald-400 font-semibold">Step 2 • Lock Your Slot</span>
                <h2 class="text-xl font-bold mt-1 mb-6">Schedule Appointment</h2>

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
                        <select id="service_select" name="service_id" required class="w-full bg-slate-800 border border-slate-700 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-emerald-500">
                            @foreach($services as $service)
                                <option value="{{ $service->id }}">{{ $service->name }} (RM {{ number_format($service->price, 2) }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-slate-400 mb-1.5">Preferred Date</label>
                            <input type="date" name="booking_date" value="{{ $selectedDate }}" min="{{ date('Y-m-d') }}"
                                onchange="window.location.href='/?date=' + this.value + '#booking-section'" required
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

    <script>
        let currentSlide = 0;
        const slides = document.querySelectorAll('.hero-slide');
        const dots = document.querySelectorAll('.hero-dot');

        function goToSlide(index) {
            currentSlide = (index + slides.length) % slides.length;
            slides.forEach((slide, i) => {
                slide.classList.toggle('hidden', i !== currentSlide);
            });
            dots.forEach((dot, i) => {
                dot.className = i === currentSlide
                    ? 'hero-dot h-2 w-6 rounded-full bg-emerald-400 transition-all'
                    : 'hero-dot h-2 w-2 rounded-full bg-slate-600 transition-all';
            });
        }

        function nextSlide() { goToSlide(currentSlide + 1); }
        function prevSlide() { goToSlide(currentSlide - 1); }

        // Auto-rotate hero banner every 4.5 seconds
        setInterval(nextSlide, 4500);

        // Clicking a service card selects it in the dropdown and scrolls to the form
        function selectService(serviceId) {
            const select = document.getElementById('service_select');
            select.value = serviceId;
            document.getElementById('booking-section').scrollIntoView({ behavior: 'smooth' });
        }
    </script>
</body>
</html>