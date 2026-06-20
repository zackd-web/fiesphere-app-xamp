<header class=" fixed w-full z-50 bg-fiesphere-white backdrop-blur-md border-b border-slate-100">
    <nav class=" container mx-auto px-4 md:px-6 max-w-[1750px] py-2.5 flex justify-between items-center">
        <div class="flex items-center gap-2">
            <img src="{{ asset('images/fiesphere.PNG') }}" alt="Logo Fiesphere" class="w-32 md:w-40 h-auto">
        </div>

        <div class="hidden lg:flex items-center gap-10 text-sm font-semibold text-fiesphere-blue percase tracking-wide">
            <a href="#home" class="nav-link">Beranda</a>
            <a href="#about" class="nav-link">Tentang</a>
            <a href="#pricing" class="nav-link">Program</a>
            <a href="#announcement" class="nav-link">Promo dan Event</a>
            <a href="#mentors" class="nav-link">Mentor Fiesphere</a>
            <a href="#gallery" class="nav-link">Galeri</a>
        </div>

        <button class="lg:hidden text-fiesphere-blue" id="mobile-toggle">
            <i data-lucide="menu" class="w-6 h-6"></i>
        </button>

         <div class="hidden lg:flex items-center gap-10 text-sm font-semibold text-fiesphere-blue percase tracking-wide">
            <a href="#home" class="nav-link">Tanya cs</a>
            <a href="https://docs.google.com/forms/d/e/1FAIpQLScSbiQ43tNwkA8DECnUS4TVWmedTiBVBrJcr-WaeieY4MfwjA/viewform?usp=send_form" target="_blank" class="bg-fiesphere-yellow px-6 py-2 rounded-lg text-fiesphere-blue hover:shadow-lg transition-all">Daftar Sekarang</a>
        </div>
    </nav>

    <!-- Mobile Dropdown -->
    <div id="mobile-menu" class=" hidden absolute top-full left-0 w-full bg-white border-b border-slate-100 flex flex-col p-6 gap-4 text-center font-bold text-fiesphere-blue">
        <a href="#home" class="nav-link">Beranda</a>
        <a href="#about" class="nav-link">Tentang</a>
        <a href="#programs" class="nav-link">Program</a>
        <a href="#announcement" class="nav-link">Promo dan Event</a>
        <a href="#mentors" class="nav-link">Mentor Fiesphere</a>
        <a href="#gallery" class="nav-link">Galeri</a>
        <a href="https://docs.google.com/forms/d/e/1FAIpQLScSbiQ43tNwkA8DECnUS4TVWmedTiBVBrJcr-WaeieY4MfwjA/viewform?usp=send_form" class="text-amber-600">Daftar Sekarang</a>
    </div>
</header>