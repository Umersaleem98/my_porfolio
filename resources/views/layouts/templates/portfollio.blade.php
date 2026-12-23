<!-- Portfolio Section -->
<section id="portfolio" class="portfolio section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <span class="subtitle">{{ $copy['portfollio_9'] }}</span>

        <h2>{{ $copy['portfollio_10'] }}</h2>

        <p>
            {{ $copy['portfollio_11'] }}
        </p>
    </div>
    <!-- End Section Title -->

    <div
        class="container"
        data-aos="fade-up"
        data-aos-delay="100"
    >
        <div
            class="isotope-layout"
            data-default-filter="*"
            data-layout="masonry"
            data-sort="original-order"
        >

            <!-- Portfolio Filters -->
            <ul
                class="portfolio-filters isotope-filters"
                data-aos="fade-up"
                data-aos-delay="200"
            >
                <li
                    data-filter="*"
                    class="filter-active"
                >
                    {{ $copy['portfollio_12'] }}
                </li>

                <li data-filter=".filter-laravel">
                    {{ $copy['portfollio_13'] }}
                </li>

                <li data-filter=".filter-mern">
                    {{ $copy['portfollio_14'] }}
                </li>

                <li data-filter=".filter-react">
                    {{ $copy['portfollio_15'] }}
                </li>

                <li data-filter=".filter-ai">
                    {{ $copy['portfollio_16'] }}
                </li>
            </ul>
            <!-- End Portfolio Filters -->

            <div
                class="row gy-4 isotope-container"
                data-aos="fade-up"
                data-aos-delay="300"
            >

                <!-- NUST Sharing Network -->
                <div
                    class="col-lg-4 col-md-6 portfolio-item isotope-item filter-laravel"
                >
                    <div class="portfolio-card">

                        <div class="portfolio-image-container">
                            <img
                                src="{{ $copy['portfollio_1'] }}"
                                alt="UI concept for NUST Sharing Network Laravel application"
                                class="img-fluid"
                                loading="lazy"
                            >

                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <span class="project-category">
                                        {{ $copy['portfollio_17'] }}
                                    </span>

                                    <h4>{{ $copy['portfollio_18'] }}</h4>
                                </div>

                                <div class="portfolio-actions">
                                    <a
                                        href="{{ $copy['portfollio_1'] }}"
                                        data-type="image" class="glightbox portfolio-link"
                                        aria-label="Preview NUST Sharing Network"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                    </a>

                                    <a
                                        href="{{ $copy['portfollio_2'] }}"
                                        class="portfolio-details"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="View NUST Sharing Network on GitHub"
                                    >
                                        <i class="bi bi-github"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="portfolio-content">
                            <p>
                                {{ $copy['portfollio_19'] }}
                            </p>
                        </div>

                        <div class="portfolio-meta">
                            <div class="project-tags">
                                <span class="tag">{{ $copy['portfollio_13'] }}</span>
                                <span class="tag">{{ $copy['portfollio_20'] }}</span>
                                <span class="tag">{{ $copy['portfollio_21'] }}</span>
                            </div>

                            <div class="project-year">
                                {{ $copy['portfollio_22'] }}
                            </div>
                        </div>

                    </div>
                </div>
                <!-- End NUST Sharing Network -->

                <!-- FixIt Pro -->
                <div
                    class="col-lg-4 col-md-6 portfolio-item isotope-item filter-laravel"
                >
                    <div class="portfolio-card">

                        <div class="portfolio-image-container">
                            <img
                                src="{{ $copy['portfollio_3'] }}"
                                alt="UI concept for FixIt Pro services marketplace"
                                class="img-fluid"
                                loading="lazy"
                            >

                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <span class="project-category">
                                        {{ $copy['portfollio_23'] }}
                                    </span>

                                    <h4>{{ $copy['portfollio_24'] }}</h4>
                                </div>

                                <div class="portfolio-actions">
                                    <a
                                        href="{{ $copy['portfollio_3'] }}"
                                        data-type="image" class="glightbox portfolio-link"
                                        aria-label="Preview FixIt Pro"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                    </a>

                                    <a
                                        href="{{ $copy['repo_1'] }}"
                                        class="portfolio-details"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Explore FixIt Pro on GitHub"
                                    >
                                        <i class="bi bi-github"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="portfolio-content">
                            <p>
                                {{ $copy['portfollio_25'] }}
                            </p>
                        </div>

                        <div class="portfolio-meta">
                            <div class="project-tags">
                                <span class="tag">{{ $copy['portfollio_13'] }}</span>
                                <span class="tag">{{ $copy['portfollio_26'] }}</span>
                                <span class="tag">{{ $copy['portfollio_27'] }}</span>
                            </div>

                            <div class="project-year">
                                {{ $copy['portfollio_28'] }}
                            </div>
                        </div>

                    </div>
                </div>
                <!-- End FixIt Pro -->

                <!-- Construction IQ -->
                <div
                    class="col-lg-4 col-md-6 portfolio-item isotope-item filter-laravel filter-ai"
                >
                    <div class="portfolio-card">

                        <div class="portfolio-image-container">
                            <img
                                src="{{ $copy['portfollio_5'] }}"
                                alt="UI concept for Construction IQ estimation and AI platform"
                                class="img-fluid"
                                loading="lazy"
                            >

                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <span class="project-category">
                                        {{ $copy['portfollio_29'] }}
                                    </span>

                                    <h4>{{ $copy['portfollio_30'] }}</h4>
                                </div>

                                <div class="portfolio-actions">
                                    <a
                                        href="{{ $copy['portfollio_5'] }}"
                                        data-type="image" class="glightbox portfolio-link"
                                        aria-label="Preview Construction IQ"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                    </a>

                                    <a
                                        href="{{ $copy['repo_2'] }}"
                                        class="portfolio-details"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Explore Construction IQ on GitHub"
                                    >
                                        <i class="bi bi-github"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="portfolio-content">
                            <p>
                                {{ $copy['portfollio_31'] }}
                            </p>
                        </div>

                        <div class="portfolio-meta">
                            <div class="project-tags">
                                <span class="tag">{{ $copy['portfollio_13'] }}</span>
                                <span class="tag">{{ $copy['portfollio_32'] }}</span>
                                <span class="tag">{{ $copy['portfollio_33'] }}</span>
                            </div>

                            <div class="project-year">
                                {{ $copy['portfollio_34'] }}
                            </div>
                        </div>

                    </div>
                </div>
                <!-- End Construction IQ -->

                <!-- TeamFlow CRM -->
                <div
                    class="col-lg-4 col-md-6 portfolio-item isotope-item filter-react"
                >
                    <div class="portfolio-card">

                        <div class="portfolio-image-container">
                            <img
                                src="{{ $copy['portfollio_6'] }}"
                                alt="UI concept for TeamFlow CRM management dashboard"
                                class="img-fluid"
                                loading="lazy"
                            >

                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <span class="project-category">
                                        {{ $copy['portfollio_35'] }}
                                    </span>

                                    <h4>{{ $copy['portfollio_36'] }}</h4>
                                </div>

                                <div class="portfolio-actions">
                                    <a
                                        href="{{ $copy['portfollio_6'] }}"
                                        data-type="image" class="glightbox portfolio-link"
                                        aria-label="Preview TeamFlow CRM"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                    </a>

                                    <a
                                        href="{{ $copy['repo_3'] }}"
                                        class="portfolio-details"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Explore TeamFlow CRM on GitHub"
                                    >
                                        <i class="bi bi-github"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="portfolio-content">
                            <p>
                                {{ $copy['portfollio_37'] }}
                            </p>
                        </div>

                        <div class="portfolio-meta">
                            <div class="project-tags">
                                <span class="tag">{{ $copy['portfollio_15'] }}</span>
                                <span class="tag">{{ $copy['portfollio_38'] }}</span>
                                <span class="tag">{{ $copy['portfollio_39'] }}</span>
                            </div>

                            <div class="project-year">
                                {{ $copy['portfollio_40'] }}
                            </div>
                        </div>

                    </div>
                </div>
                <!-- End TeamFlow CRM -->

                <!-- Mock Test Portal -->
                <div
                    class="col-lg-4 col-md-6 portfolio-item isotope-item filter-laravel filter-react"
                >
                    <div class="portfolio-card">

                        <div class="portfolio-image-container">
                            <img
                                src="{{ $copy['portfollio_7'] }}"
                                alt="UI concept for Online mock test and examination portal"
                                class="img-fluid"
                                loading="lazy"
                            >

                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <span class="project-category">
                                        {{ $copy['portfollio_41'] }}
                                    </span>

                                    <h4>{{ $copy['portfollio_42'] }}</h4>
                                </div>

                                <div class="portfolio-actions">
                                    <a
                                        href="{{ $copy['portfollio_7'] }}"
                                        data-type="image" class="glightbox portfolio-link"
                                        aria-label="Preview Mock Test Portal"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                    </a>

                                    <a
                                        href="{{ $copy['repo_4'] }}"
                                        class="portfolio-details"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Explore Mock Test Portal on GitHub"
                                    >
                                        <i class="bi bi-github"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="portfolio-content">
                            <p>
                                {{ $copy['portfollio_43'] }}
                            </p>
                        </div>

                        <div class="portfolio-meta">
                            <div class="project-tags">
                                <span class="tag">{{ $copy['portfollio_13'] }}</span>
                                <span class="tag">{{ $copy['portfollio_15'] }}</span>
                                <span class="tag">{{ $copy['portfollio_44'] }}</span>
                            </div>

                            <div class="project-year">
                                {{ $copy['portfollio_45'] }}
                            </div>
                        </div>

                    </div>
                </div>
                <!-- End Mock Test Portal -->

                <!-- MERN Admin Dashboard -->
                <div
                    class="col-lg-4 col-md-6 portfolio-item isotope-item filter-mern"
                >
                    <div class="portfolio-card">

                        <div class="portfolio-image-container">
                            <img
                                src="{{ $copy['portfollio_8'] }}"
                                alt="UI concept for MERN admin management dashboard"
                                class="img-fluid"
                                loading="lazy"
                            >

                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <span class="project-category">
                                        {{ $copy['portfollio_46'] }}
                                    </span>

                                    <h4>{{ $copy['portfollio_47'] }}</h4>
                                </div>

                                <div class="portfolio-actions">
                                    <a
                                        href="{{ $copy['portfollio_8'] }}"
                                        data-type="image" class="glightbox portfolio-link"
                                        aria-label="Preview MERN Admin Dashboard"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                    </a>

                                    <a
                                        href="{{ $copy['repo_5'] }}"
                                        class="portfolio-details"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="Explore MERN Admin Dashboard on GitHub"
                                    >
                                        <i class="bi bi-github"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <div class="portfolio-content">
                            <p>
                                {{ $copy['portfollio_48'] }}
                            </p>
                        </div>

                        <div class="portfolio-meta">
                            <div class="project-tags">
                                <span class="tag">{{ $copy['portfollio_14'] }}</span>
                                <span class="tag">{{ $copy['portfollio_49'] }}</span>
                                <span class="tag">{{ $copy['portfollio_50'] }}</span>
                            </div>

                            <div class="project-year">
                                {{ $copy['portfollio_51'] }}
                            </div>
                        </div>

                    </div>
                </div>
                <!-- End MERN Admin Dashboard -->

            </div>
        </div>

        <!-- Portfolio CTA -->
        <div
            class="portfolio-bottom"
            data-aos="fade-up"
            data-aos-delay="400"
        >
            <div class="row align-items-center">

                <div class="col-lg-8">
                    <h3>{{ $copy['portfollio_52'] }}</h3>

                    <p>
                        {{ $copy['portfollio_53'] }}
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end text-center">
                    <a
                        href="{{ $copy['repo_6'] }}"
                        class="btn btn-accent"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <i class="bi bi-github me-2"></i>
                        {{ $copy['portfollio_54'] }}
                    </a>
                </div>

            </div>
        </div>
        <!-- End Portfolio CTA -->

    </div>

</section>
<!-- /Portfolio Section -->
