@include('layouts.templates.head')

<body class="index-page">

    @include('layouts.templates.header')

    <main class="main">

        @include('layouts.templates.hero')
        @include('layouts.templates.about')
        @include('layouts.templates.resume')
        @include('layouts.templates.services')
        @include('layouts.templates.portfollio')
        @include('layouts.templates.contact')
        @include('layouts.templates.whatsapp')


    </main>

    @include('layouts.templates.footer')

    <!-- Scroll Top -->
    <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
            class="bi bi-arrow-up-short"></i></a>

    <!-- Preloader -->
    <div id="preloader"></div>

    @include('layouts.templates.script')
