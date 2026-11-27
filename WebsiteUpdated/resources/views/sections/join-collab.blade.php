<section
    id="join-collab"
    class="relative w-full overflow-hidden bg-[#081226] py-16 sm:py-20 lg:py-24 shadow-[0_14px_45px_rgba(7,21,61,0.22)]"
>
    {{-- Full-Bleed Background Photo (Clearly Visible Through Dark Shadow Overlay) --}}
    <img
        src="{{ asset('images/join_collab_banner.jpg') }}"
        alt="Join Chalkbyte Team or Collaborate With Us"
        class="absolute inset-0 w-full h-full object-cover object-center brightness-[0.82] saturate-[0.85] select-none pointer-events-none"
        loading="lazy"
    >

    {{-- Translucent Dark Slate Shadow Overlay + Soft Vignette Matching Reference Banner --}}
    <div class="absolute inset-0 bg-[#0A1428]/55 pointer-events-none"></div>
    <div
        class="absolute inset-0 pointer-events-none"
        style="background: radial-gradient(circle at center, rgba(10, 20, 42, 0.35) 0%, rgba(5, 11, 26, 0.78) 100%); box-shadow: inset 0 28px 65px rgba(4, 9, 22, 0.72), inset 0 -28px 65px rgba(4, 9, 22, 0.72);"
    ></div>

    {{-- Centered Banner Content --}}
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
        {{-- Pill Badge Matching FAQ / Site Section Badge Style --}}
        <div class="mb-4">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#EFF6FF] text-[#0866F5] text-xs sm:text-[13px] font-bold tracking-wider uppercase border border-[#DFEAFF] shadow-xs">
                <span class="w-4 h-4 rounded-full border border-red-400 text-red-500 font-bold flex items-center justify-center text-[10px] leading-none">
                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
                    </svg>
                </span>
                <span>CAREERS &amp; PARTNERSHIPS</span>
            </span>
        </div>

        {{-- Bold Centered White Heading --}}
        <h2 class="text-3xl sm:text-4xl lg:text-[48px] font-[800] text-white tracking-tight leading-[1.15] drop-shadow-[0_3px_14px_rgba(0,0,0,0.55)]">
            Join Our Team or Collaborate With Us
        </h2>

        {{-- Concise Subtitle --}}
        <p class="text-sm sm:text-base text-[#E2ECFF]/90 max-w-2xl mx-auto mt-3 leading-relaxed drop-shadow-[0_2px_8px_rgba(0,0,0,0.55)]">
            Work with Chalkbyte as an educator, industry mentor, curriculum creator, or institutional partner.
        </p>

        {{-- Centered Row of 2 Solid Action Links to Contact Us Section --}}
        <div x-data class="mt-7 sm:mt-8 flex flex-wrap items-center justify-center gap-4">
            <a
                href="{{ route('contact') }}"
                class="min-w-[200px] sm:min-w-[215px] px-7 py-3.5 rounded-[8px] bg-[#1479FF] hover:bg-[#0866F5] text-white font-bold text-sm sm:text-[15px] inline-flex items-center justify-center gap-2.5 shadow-[0_10px_25px_rgba(0,0,0,0.35)] transition-all duration-200 hover:-translate-y-0.5 cursor-pointer select-none"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9" cy="7" r="4"></circle>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 8v6M22 11h-6"></path>
                </svg>
                <span>Join Our Team</span>
            </a>

            <a
                href="#contact"
                @click="window.dispatchEvent(new CustomEvent('prefill-contact', { detail: { subject: 'Collaborate With Us' } }))"
                class="min-w-[200px] sm:min-w-[215px] px-7 py-3.5 rounded-[8px] bg-[#16C784] hover:bg-[#12B073] text-white font-bold text-sm sm:text-[15px] inline-flex items-center justify-center gap-2.5 shadow-[0_10px_25px_rgba(0,0,0,0.35)] transition-all duration-200 hover:-translate-y-0.5 cursor-pointer select-none"
            >
                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 1 1 0 5.292M15 21H3v-1a6 6 0 0 1 12 0v1zm0 0h6v-1a6 6 0 0 0-9-5.197"></path>
                </svg>
                <span>Collaborate With Us</span>
            </a>
        </div>
    </div>
</section>
