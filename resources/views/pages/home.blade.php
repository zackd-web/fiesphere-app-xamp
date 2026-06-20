<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    @include('pages.partials.head')
</head>
<body class="bg-white text-slate-800 font-sans antialiased">

    @include('pages.partials.navbar')

    <main>
        @include('pages.partials.hero')
        @include('pages.partials.about')
        @include('pages.partials.facility')
        @include('pages.partials.programs')
        @include('pages.partials.class_type')
        @include('pages.partials.pricing')
        @include('pages.partials.gallery')
        @include('pages.partials.mentors')
        @include('pages.partials.promo_and_event')
        <!-- @include('pages.partials.register') -->
        @include('pages.partials.testimonials')
        @include('pages.partials.faq')
    </main>
    @include('pages.partials.contact')

    @include('pages.partials.footer')

    @include('pages.partials.scripts')
</body>
</html>