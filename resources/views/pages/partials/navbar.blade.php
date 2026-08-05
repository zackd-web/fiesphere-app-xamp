<header class="fixed top-0 left-0 z-50 w-full bg-white border-b border-slate-100 shadow-sm">
    <nav class="container mx-auto px-4 md:px-6 max-w-[1750px] py-2.5 flex justify-between items-center">
        <!-- Logo -->
        <a href="#home" class="shrink-0">
            <img
                src="{{ asset('images/fiesphere.PNG') }}"
                alt="Logo Fiesphere"
                class="w-36 lg:w-40 h-auto">
        </a>
        <!-- Desktop Menu -->
        <div class="hidden lg:flex flex-1 justify-center">
            <ul class="flex items-center gap-6 xl:gap-8 text-sm font-semibold text-fiesphere-blue">
                <li><a href="#home" class="nav-link whitespace-nowrap">Beranda</a></li>
                <li><a href="#about" class="nav-link whitespace-nowrap">Tentang</a></li>
                <li><a href="#pricing" class="nav-link whitespace-nowrap">Program</a></li>
                <li><a href="#announcement" class="nav-link whitespace-nowrap">Promo & Event</a></li>
                <li><a href="#mentors" class="nav-link whitespace-nowrap">Mentor Fiesphere</a></li>
                <li><a href="#gallery" class="nav-link whitespace-nowrap">Galeri</a></li>
            </ul>
        </div>
        <!-- Desktop Right -->
        <div class="hidden lg:flex items-center gap-5 shrink-0 text-sm font-semibold">
            <a
                href="https://wa.me/6285292409545"
                target="_blank"
                class="nav-link whitespace-nowrap">
                Tanya CS
            </a>
            <a
                href="https://docs.google.com/forms/d/e/1FAIpQLScSbiQ43tNwkA8DECnUS4TVWmedTiBVBrJcr-WaeieY4MfwjA/viewform?usp=send_form"
                target="_blank"
                class="bg-fiesphere-yellow text-fiesphere-blue px-6 py-2 rounded-lg hover:shadow-lg transition-all whitespace-nowrap">
                Daftar Sekarang
            </a>
        </div>
        <!-- Mobile Button -->
        <button
            id="mobile-toggle"
            class="ml-auto lg:hidden text-fiesphere-blue">
            <i data-lucide="menu" class="w-7 h-7"></i>
        </button>
    </nav>
    <!-- Mobile Menu -->
    <div
        id="mobile-menu"
        class="hidden absolute top-full left-0 w-full bg-white border-b border-slate-100 shadow-lg">
        <div class="flex flex-col p-6 text-center text-fiesphere-blue">
            <a href="#home" class="py-3 nav-link">Beranda</a>
            <a href="#about" class="py-3 nav-link">Tentang</a>
            <a href="#pricing" class="py-3 nav-link">Program</a>
            <a href="#announcement" class="py-3 nav-link">
                Promo & Event
            </a>
            <a href="#mentors" class="py-3 nav-link">
                Mentor Fiesphere
            </a>
            <a href="#gallery" class="py-3 nav-link">
                Galeri
            </a>
            <a
                href="https://wa.me/6285292409545"
                target="_blank"
                class="py-3 nav-link">
                Tanya CS
            </a>
            <a
                href="https://docs.google.com/forms/d/e/1FAIpQLScSbiQ43tNwkA8DECnUS4TVWmedTiBVBrJcr-WaeieY4MfwjA/viewform?usp=send_form"
                target="_blank"
                class="mt-4 bg-fiesphere-yellow text-fiesphere-blue text-sm font-semibold px-6 py-3 rounded-lg hover:shadow-lg transition-all">
                Daftar Sekarang
            </a>
        </div>
    </div>
</header>