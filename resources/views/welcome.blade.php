@include('layouts.templates.head')

<body class="index-page">
@if($preview)<a href="/admin/content" style="position:fixed;z-index:9999;bottom:10px;left:12px;padding:12px 20px;border-radius:9px;background:#ffde86;color:#221633">Draft preview · Return to editor</a>@endif

    @include('layouts.templates.header')

    <main class="main">

        @include('layouts.templates.hero')
        @include('layouts.templates.portfollio')
        @include('layouts.templates.about')
        @include('layouts.templates.resume')
        @include('layouts.templates.services')

        @include('layouts.templates.contact')
        @include('layouts.templates.whatsapp')


    </main>

    @include('layouts.templates.footer')

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->


    @include('layouts.templates.script')
