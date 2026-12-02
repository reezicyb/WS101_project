<?php
// includes/hero_landing.php — Full-Viewport Interactive 3D Landing Hero Component
$is_logged_in = isset($_SESSION['user_id']);
$active_count = intval($viewData['active_count'] ?? 0);
?>

<link rel="stylesheet" href="assets/css/hero_landing.css?v=3">

<section id="heroLandingSection" class="relative min-h-[calc(100vh-5rem)] flex items-center pb-10 overflow-hidden">
    <!-- INTERACTIVE 3D PARTICLE CONSTELLATION CANVAS -->
    <canvas id="hero3dCanvas" class="absolute inset-0 w-full h-full pointer-events-none z-0"></canvas>

    <!-- ARCHITECTURAL GRID, 3D HORIZON FLOOR, ENERGY STREAMS & PULSE WAVE -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <!-- Synchronized 52px Architectural Grid Highlight -->
        <div style="background-image: linear-gradient(to right, rgba(56, 189, 248, 0.24) 1px, transparent 1px), linear-gradient(to bottom, rgba(56, 189, 248, 0.24) 1px, transparent 1px); background-size: 52px 52px; mask-image: radial-gradient(ellipse 75% 68% at 65% 48%, #000 28%, transparent 94%);"
             class="absolute inset-0"></div>

        <!-- 3D Perspective Receding Horizon Floor -->
        <div class="ep-horizon-floor absolute inset-x-0 bottom-0 h-52 opacity-40"></div>

        <!-- Radar Sweep Beam -->
        <div style="animation: epGridScan 7s ease-in-out infinite;"
             class="absolute inset-x-0 h-44 bg-gradient-to-b from-transparent via-sky-500/[0.08] to-transparent"></div>

        <!-- Volumetric Ambient Glow Orbs -->
        <div style="animation: epOrbBreath 11s ease-in-out infinite;"
             class="absolute -top-24 left-[12%] w-[34rem] h-[34rem] bg-sky-500/15 rounded-full blur-3xl"></div>
        <div style="animation: epOrbBreath 13s ease-in-out infinite reverse;"
             class="absolute bottom-[-4rem] right-[8%] w-[38rem] h-[38rem] bg-indigo-600/16 rounded-full blur-3xl"></div>

        <!-- Vertical Energy Data Streams -->
        <span style="left: 14%; bottom: 10%; animation: epStreamRise 5.2s ease-in-out infinite;" class="absolute w-[1.5px] h-16 bg-gradient-to-t from-transparent via-sky-400 to-transparent"></span>
        <span style="left: 48%; bottom: 18%; animation: epStreamRise 6.4s ease-in-out 1.5s infinite;" class="absolute w-[1.5px] h-20 bg-gradient-to-t from-transparent via-indigo-400 to-transparent"></span>
        <span style="left: 61%; bottom: 8%; animation: epStreamRise 5.8s ease-in-out 2.4s infinite;" class="absolute w-[1.5px] h-16 bg-gradient-to-t from-transparent via-sky-300 to-transparent"></span>
        <span style="left: 91%; bottom: 14%; animation: epStreamRise 6.1s ease-in-out 0.9s infinite;" class="absolute w-[1.5px] h-20 bg-gradient-to-t from-transparent via-blue-400 to-transparent"></span>

        <!-- Glowing Grid Intersection Beacons -->
        <span style="left: 16%; top: 22%; animation: epNodeBeacon 4.4s ease-in-out infinite;" class="absolute w-1.5 h-1.5 rounded-full bg-sky-400"></span>
        <span style="left: 42%; top: 16%; animation: epNodeBeacon 5.2s ease-in-out 1.2s infinite;" class="absolute w-1.5 h-1.5 rounded-full bg-indigo-400"></span>
        <span style="left: 52%; top: 74%; animation: epNodeBeacon 4.8s ease-in-out 2.1s infinite;" class="absolute w-1.5 h-1.5 rounded-full bg-sky-300"></span>
        <span style="left: 88%; top: 24%; animation: epNodeBeacon 5.0s ease-in-out 0.6s infinite;" class="absolute w-1.5 h-1.5 rounded-full bg-blue-400"></span>
        <span style="left: 90%; top: 76%; animation: epNodeBeacon 4.5s ease-in-out 1.7s infinite;" class="absolute w-1.5 h-1.5 rounded-full bg-sky-400"></span>
    </div>

    <!-- MAIN HERO STAGE -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-4 w-full relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
        
        <!-- LEFT: OVERSIZED HEADLINE & 3D CTA BUTTONS -->
        <div class="lg:col-span-7 text-center lg:text-left">
            <div class="ep-anim-1 inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-sky-500/10 border border-sky-500/30 text-sky-300 text-xs font-extrabold uppercase tracking-widest mb-6 shadow-[inset_0_1px_0_rgba(255,255,255,0.12)] backdrop-blur-md">
                <span class="w-2 h-2 rounded-full bg-sky-400 animate-pulse"></span>
                Next-Gen Event &amp; Ticketing Platform
            </div>

            <h1 class="ep-anim-2 text-4xl sm:text-6xl xl:text-[4.25rem] font-black text-white tracking-tight leading-[1.06] mb-6">
                Your Gateway to <br/>
                <span class="ep-shimmer-text text-transparent bg-clip-text bg-gradient-to-r from-sky-400 via-indigo-400 to-blue-400">
                    Unforgettable Live
                </span><br/>
                Experiences.
            </h1>

            <p class="ep-anim-3 text-sm sm:text-base text-slate-300/90 max-w-xl mx-auto lg:mx-0 leading-relaxed mb-8">
                EventPulse connects students, creators, and communities with university symposiums, tech summits, and live showcases—complete with real-time seat tracking and instant digital passes.
            </p>

            <!-- 3D ACTION BUTTONS -->
            <div class="ep-anim-4 flex flex-wrap items-center justify-center lg:justify-start gap-4 mb-10">
                <a href="#discoverEventsSection"
                   class="ep-smooth-scroll ep-cta-sheen group relative overflow-hidden inline-flex items-center gap-2.5 px-7 py-4 rounded-2xl bg-gradient-to-b from-sky-500 to-blue-600 hover:from-sky-400 hover:to-blue-500 border-t border-white/30 text-white text-xs sm:text-sm font-extrabold uppercase tracking-wider shadow-[0_5px_0_#1e40af,0_14px_28px_rgba(37,99,235,0.35)] active:translate-y-[2px] active:shadow-[0_2px_0_#1e40af] transition-all duration-150">
                    <span class="relative z-10">Browse Events</span>
                    <svg class="w-4 h-4 relative z-10 group-hover:translate-y-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                </a>

                <?php if ($is_logged_in): ?>
                    <a href="create_event.php"
                       class="inline-flex items-center gap-2 px-6 py-4 rounded-2xl bg-slate-900/90 hover:bg-slate-800 border border-slate-700 border-t-white/15 text-slate-100 text-xs sm:text-sm font-extrabold uppercase tracking-wider shadow-[0_4px_0_#0f172a,0_10px_20px_rgba(0,0,0,0.45)] active:translate-y-[2px] transition-all duration-150 backdrop-blur-md">
                        <span>+ Host an Event</span>
                    </a>
                <?php else: ?>
                    <button type="button"
                            onclick="openModal('signupModal')"
                            class="inline-flex items-center gap-2 px-6 py-4 rounded-2xl bg-slate-900/90 hover:bg-slate-800 border border-slate-700 border-t-white/15 text-slate-100 text-xs sm:text-sm font-extrabold uppercase tracking-wider shadow-[0_4px_0_#0f172a,0_10px_20px_rgba(0,0,0,0.45)] active:translate-y-[2px] transition-all duration-150 backdrop-blur-md">
                        <span>Host an Event</span>
                    </button>
                <?php endif; ?>
            </div>

            <!-- INTERACTIVE 3D TILT MINI FEATURE STRIP -->
            <div class="ep-anim-5 grid grid-cols-3 gap-3 max-w-lg mx-auto lg:mx-0">
                <div class="ep-stat-3d bg-slate-900/85 border border-slate-800 hover:border-sky-500/40 border-t-white/15 rounded-2xl p-3.5 shadow-[0_10px_20px_rgba(0,0,0,0.5)] backdrop-blur-md transition-all duration-150 cursor-default">
                    <span class="block text-xl sm:text-2xl font-black font-mono text-sky-400"><?php echo $active_count; ?></span>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mt-0.5">Live Events</span>
                </div>
                <div class="ep-stat-3d bg-slate-900/85 border border-slate-800 hover:border-sky-500/40 border-t-white/15 rounded-2xl p-3.5 shadow-[0_10px_20px_rgba(0,0,0,0.5)] backdrop-blur-md transition-all duration-150 cursor-default">
                    <span class="block text-xl sm:text-2xl font-black font-mono text-white">100%</span>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mt-0.5">Instant Pass</span>
                </div>
                <div class="ep-stat-3d bg-slate-900/85 border border-slate-800 hover:border-indigo-500/40 border-t-white/15 rounded-2xl p-3.5 shadow-[0_10px_20px_rgba(0,0,0,0.5)] backdrop-blur-md transition-all duration-150 cursor-default">
                    <span class="block text-xl sm:text-2xl font-black font-mono text-indigo-400">24/7</span>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mt-0.5">Live Seats</span>
                </div>
            </div>
        </div>

        <!-- RIGHT: 3-AXIS GYROSCOPE & FLIPPABLE 3D HOLOGRAPHIC TICKET STAGE -->
        <div class="lg:col-span-5 flex justify-center relative py-6" style="perspective: 1300px;">
            
            <!-- Architectural HUD Corner Targeting Brackets -->
            <div class="hidden sm:block absolute inset-4 pointer-events-none opacity-45">
                <span class="absolute top-0 left-0 w-5 h-5 border-t-2 border-l-2 border-sky-400/70 rounded-tl-lg"></span>
                <span class="absolute top-0 right-0 w-5 h-5 border-t-2 border-r-2 border-sky-400/70 rounded-tr-lg"></span>
                <span class="absolute bottom-0 left-0 w-5 h-5 border-b-2 border-l-2 border-indigo-400/70 rounded-bl-lg"></span>
                <span class="absolute bottom-0 right-0 w-5 h-5 border-b-2 border-r-2 border-indigo-400/70 rounded-br-lg"></span>
            </div>

            <!-- Triple 3D Gyroscope Orbital Rings -->
            <div class="absolute inset-0 flex items-center justify-center pointer-events-none" style="transform-style: preserve-3d;">
                <div style="animation: epOrbitSpinA 15s linear infinite; transform-style: preserve-3d;"
                     class="w-[24rem] h-[24rem] sm:w-[27rem] sm:h-[27rem] rounded-full border border-sky-400/35 shadow-[0_0_28px_rgba(56,189,248,0.18)] relative">
                    <span class="absolute -top-1.5 left-1/2 -translate-x-1/2 w-3 h-3 rounded-full bg-sky-400 shadow-[0_0_16px_#38bdf8]"></span>
                </div>
                <div style="animation: epOrbitSpinB 21s linear infinite; transform-style: preserve-3d;"
                     class="absolute w-[21rem] h-[21rem] sm:w-[24rem] sm:h-[24rem] rounded-full border border-dashed border-indigo-400/40 relative">
                    <span class="absolute -bottom-1.5 left-1/2 -translate-x-1/2 w-2.5 h-2.5 rounded-full bg-indigo-400 shadow-[0_0_14px_#818cf8]"></span>
                </div>
                <div style="animation: epOrbitSpinC 12s linear infinite; transform-style: preserve-3d;"
                     class="absolute w-[18rem] h-[18rem] sm:w-[20.5rem] sm:h-[20.5rem] rounded-full border border-blue-400/25 relative">
                    <span class="absolute top-1/2 -right-1.5 -translate-y-1/2 w-2 h-2 rounded-full bg-cyan-300 shadow-[0_0_12px_#67e8f9]"></span>
                </div>
            </div>

            <!-- Interactive 3D Depth & Tilt Stage -->
            <div id="hero3dStage"
                 style="transform: rotateY(-11deg) rotateX(7deg); transform-style: preserve-3d;"
                 class="relative w-full max-w-sm transition-transform duration-200 ease-out">
                
                <!-- Flip Radial Pulse Shockwave -->
                <div id="hero3dShockwave"
                     class="absolute inset-0 rounded-3xl border-2 border-sky-400/70 opacity-0 pointer-events-none"></div>

                <!-- Volumetric Backlight -->
                <div style="transform: translateZ(-110px);"
                     class="absolute -inset-5 rounded-3xl bg-gradient-to-tr from-sky-500/35 via-blue-600/25 to-indigo-500/35 blur-2xl pointer-events-none"></div>

                <!-- 3D Depth Stack Plates -->
                <div style="transform: translate3d(26px, 24px, -84px);" class="absolute inset-0 rounded-3xl bg-slate-900/50 border border-indigo-500/25 shadow-2xl pointer-events-none"></div>
                <div style="transform: translate3d(13px, 12px, -42px);" class="absolute inset-0 rounded-3xl bg-slate-900/75 border border-sky-500/30 shadow-2xl pointer-events-none"></div>

                <!-- Floating 3D Satellite Chips -->
                <div style="animation: epFloatChipA 4.6s ease-in-out infinite;"
                     class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-900/95 border border-sky-500/45 border-t-white/25 shadow-[0_14px_28px_rgba(0,0,0,0.85)] absolute -top-5 -left-5 z-20 pointer-events-none">
                    <span class="w-2 h-2 rounded-full bg-sky-400 animate-ping"></span>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-sky-300">Instant Digital Pass</span>
                </div>

                <div style="animation: epFloatChipC 5.6s ease-in-out infinite;"
                     class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-900/95 border border-cyan-500/40 border-t-white/25 shadow-[0_14px_28px_rgba(0,0,0,0.85)] absolute top-1/2 -left-8 -translate-y-1/2 z-20 pointer-events-none">
                    <span class="w-2 h-2 rounded-full bg-cyan-400"></span>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-cyan-200">Tap to Flip Card</span>
                </div>

                <div style="animation: epFloatChipB 5.2s ease-in-out infinite;"
                     class="hidden sm:flex items-center gap-2 px-3 py-1.5 rounded-xl bg-slate-900/95 border border-emerald-500/40 border-t-white/25 shadow-[0_14px_28px_rgba(0,0,0,0.85)] absolute -bottom-5 -right-4 z-20 pointer-events-none">
                    <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-emerald-300">Live Seat Sync</span>
                </div>

                <!-- FLIPPABLE 3D CARD WRAPPER (FRONT & BACK FACES) -->
                <div id="hero3dFlipper"
                     style="transform-style: preserve-3d; transition: transform 0.7s cubic-bezier(0.22, 1, 0.36, 1);"
                     class="relative cursor-pointer select-none">

                    <!-- FRONT FACE: EVENTPULSE VIP PASS -->
                    <div style="backface-visibility: hidden;"
                         class="relative rounded-3xl bg-slate-900/95 border border-slate-700/80 border-t-white/25 shadow-[0_30px_60px_rgba(0,0,0,0.88),inset_0_1px_0_rgba(255,255,255,0.18)] overflow-hidden backdrop-blur-xl">
                        <!-- Holographic Iridescent Prism + Specular Glare -->
                        <div id="hero3dHolo" class="absolute inset-0 pointer-events-none opacity-0 transition-opacity duration-200 mix-blend-screen"></div>
                        <div id="hero3dGlare" class="absolute inset-0 pointer-events-none opacity-0 transition-opacity duration-200"></div>

                        <div id="heroPassHeader" class="px-6 py-5 bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-500 border-b border-black/30 flex items-center justify-between transition-all duration-300">
                            <span class="text-xs font-black uppercase tracking-widest text-white">EventPulse Pass</span>
                            <span id="heroPassCode" class="px-2.5 py-0.5 rounded-lg bg-slate-950/35 border border-white/25 text-[10px] font-mono font-bold text-white">#EP-2026</span>
                        </div>

                        <div class="p-6 space-y-4">
                            <div>
                                <span class="text-[10px] font-extrabold uppercase tracking-widest text-sky-400">Featured Experience</span>
                                <h3 class="text-xl font-black text-white mt-1">Tech, Startups &amp; Campus Summits</h3>
                                <p class="text-xs text-slate-400 mt-1.5 leading-relaxed">Select a tier below to preview pass access in real time.</p>
                            </div>

                            <!-- Interactive Tier Selector Pills -->
                            <div class="flex items-center gap-1.5">
                                <button type="button" data-tier="free" class="ep-pass-tier-btn px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-900 text-slate-400 border border-slate-800 hover:text-white transition">Free</button>
                                <button type="button" data-tier="standard" class="ep-pass-tier-btn px-2 py-0.5 rounded-md text-[10px] font-bold bg-slate-900 text-slate-400 border border-slate-800 hover:text-white transition">Standard</button>
                                <button type="button" data-tier="vip" class="ep-pass-tier-btn px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-sky-500/20 text-sky-300 border border-sky-500/40 transition">VIP</button>
                            </div>

                            <div class="bg-slate-950 border border-slate-800 rounded-2xl p-4 space-y-2.5 shadow-[inset_0_2px_6px_rgba(0,0,0,0.75)] text-xs">
                                <div class="flex justify-between gap-2">
                                    <span class="text-slate-400">Access Perk</span>
                                    <span id="heroPassPerk" class="font-bold text-sky-300 text-right">Front-Row VIP + Fast-Track Pass</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-slate-400">Confirmation</span>
                                    <span class="font-bold text-white">Instant Digital Pass</span>
                                </div>
                            </div>

                            <div class="border-t border-dashed border-slate-700/80 pt-4 flex items-center justify-between">
                                <span class="font-mono text-[11px] font-bold text-slate-400">TAP CARD TO FLIP ↻</span>
                                <a href="#discoverEventsSection" onclick="event.stopPropagation()" class="ep-smooth-scroll text-xs font-extrabold text-sky-400 hover:text-sky-300 transition">Explore &rarr;</a>
                            </div>
                        </div>
                    </div>

                    <!-- BACK FACE: EVENTPULSE BRAND EMBLEM & DIGITAL PASS -->
                    <div style="backface-visibility: hidden; transform: rotateY(180deg);"
                         class="absolute inset-0 rounded-3xl bg-slate-900/95 border border-sky-500/40 border-t-white/25 shadow-[0_30px_60px_rgba(0,0,0,0.88)] overflow-hidden backdrop-blur-xl flex flex-col justify-between">
                        <div class="px-6 py-4 bg-gradient-to-r from-indigo-600 via-blue-600 to-sky-500 border-b border-black/30 flex items-center justify-between">
                            <span class="text-xs font-black uppercase tracking-widest text-white">EventPulse Official Pass</span>
                            <span class="font-mono text-[10px] font-bold text-white/95">VERIFIED</span>
                        </div>

                        <div class="p-6 flex flex-col items-center text-center my-auto space-y-3.5">
                            <!-- 3D Glowing EventPulse Lightning Emblem -->
                            <div style="animation: epLogoFloat 3.8s ease-in-out infinite;" class="relative flex items-center justify-center">
                                <div class="w-24 h-24 rounded-full border border-sky-400/35 bg-sky-500/5 flex items-center justify-center shadow-[0_0_32px_rgba(56,189,248,0.25)]">
                                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-tr from-sky-500 via-blue-600 to-indigo-500 border-t border-white/35 flex items-center justify-center shadow-[0_10px_25px_rgba(37,99,235,0.55)]">
                                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <p class="text-sm font-black tracking-tight text-white">
                                    EVENT<span class="text-transparent bg-clip-text bg-gradient-to-r from-sky-400 to-blue-500">PULSE</span>
                                </p>
                                <p class="font-mono text-[11px] font-extrabold text-sky-300 tracking-wider mt-0.5">DIGITAL TICKET &amp; SEAT PASS</p>
                                <p class="text-[11px] text-slate-400 mt-1.5 leading-relaxed">Instant seat reservation &amp; fast-track digital confirmation across partner venues.</p>
                            </div>

                            <!-- Mini Status Pills -->
                            <div class="flex items-center gap-2 pt-1">
                                <span class="px-2.5 py-1 rounded-lg bg-emerald-500/10 border border-emerald-500/30 text-[10px] font-bold text-emerald-300">SEAT RESERVED</span>
                                <span class="px-2.5 py-1 rounded-lg bg-sky-500/10 border border-sky-500/30 text-[10px] font-bold text-sky-300">CONFIRMED</span>
                            </div>
                        </div>

                        <div class="px-6 py-3.5 border-t border-dashed border-slate-700/80 flex items-center justify-between text-[11px]">
                            <span class="font-mono font-bold text-slate-400">TAP TO FLIP BACK ↺</span>
                            <a href="#discoverEventsSection" onclick="event.stopPropagation()" class="ep-smooth-scroll font-extrabold text-sky-400 hover:text-sky-300">Book Now &rarr;</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script src="assets/js/hero_landing.js?v=3"></script>