<style>
    /* Header logo */
    #header .logo {
        display: inline-flex;
        align-items: center;
        flex-shrink: 0;
        padding: 0;
    }

    #header .logo img {
        width: auto;
        height: 74px;
        max-width: 310px;
        object-fit: contain;
        object-position: left center;
        transition: height 0.3s ease;
    }

    /* Tablet */
    @media (max-width: 1199.98px) {
        #header .logo img {
            height: 56px;
            max-width: 180px;
        }
    }

    /* Mobile */
    @media (max-width: 575.98px) {
        #header .logo img {
            height: 46px;
            max-width: 145px;
        }

        #header .btn-getstarted {
            padding: 8px 13px;
            margin-left: 8px;
            font-size: 12px;
            white-space: nowrap;
        }

        #header .mobile-nav-toggle {
            margin-left: 8px;
            font-size: 26px;
        }
    }

    /* Very small mobile screens */
    @media (max-width: 380px) {
        #header .logo img {
            height: 40px;
            max-width: 120px;
        }

        #header .btn-getstarted {
            padding: 7px 10px;
            font-size: 11px;
        }
    }
</style>

<header
    id="header"
    class="header d-flex align-items-center fixed-top"
>
    <div
        class="container-fluid container-xl position-relative d-flex align-items-center"
    >

        <!-- Logo -->
        <a
            href="#hero"
            class="logo d-flex align-items-center me-auto"
            aria-label="CandyCode Coffee · {{ $copy['header_1'] }} home"
        >
            <img class="cc-logo" src="/brand/candycode-dark.svg" alt="CandyCode Coffee">
        </a>
        <!-- End Logo -->

        <!-- Navigation -->
        <nav id="navmenu" class="navmenu">
            <ul>
                <li>
                    <a href="#hero" class="active">
                        {{ $copy['header_2'] }}
                    </a>
                </li>

                <li>
                    <a href="#about">
                        {{ $copy['header_3'] }}
                    </a>
                </li>

                <li>
                    <a href="#resume">
                        {{ $copy['header_4'] }}
                    </a>
                </li>

                <li>
                    <a href="#services">
                        {{ $copy['header_5'] }}
                    </a>
                </li>

                <li>
                    <a href="#portfolio">
                        {{ $copy['header_6'] }}
                    </a>
                </li>

                <li>
                    <a href="#contact">
                        {{ $copy['header_7'] }}
                    </a>
                </li>
            <li><a href="/track">{{ $copy['header_8'] }}</a></li></ul>

            <i
                class="mobile-nav-toggle d-xl-none bi bi-list"
                aria-label="Toggle navigation"
            ></i>
        </nav>
        <!-- End Navigation -->

        <!-- Contact Button -->
        <a
            class="btn-getstarted"
            href="/order"
        >
            {{ $copy['header_9'] }}
        </a>

    </div>
</header>
