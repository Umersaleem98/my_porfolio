<!-- Portfolio Section -->
<section id="portfolio" class="portfolio section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <span class="subtitle">Portfolio</span>

        <h2>Featured Projects</h2>

        <p>
            A selection of advanced software projects demonstrating my experience
            in Laravel architecture, MERN applications, API-driven systems,
            role-based platforms, workflow automation, and responsive interfaces.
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
                    All Projects
                </li>

                <li data-filter=".filter-laravel">
                    Laravel
                </li>

                <li data-filter=".filter-mern">
                    MERN
                </li>

                <li data-filter=".filter-react">
                    React
                </li>

                <li data-filter=".filter-ai">
                    AI Systems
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
                                src="{{ asset('templates/assets/img/portfolio/portfolio-1.webp') }}"
                                alt="NUST Sharing Network Laravel application"
                                class="img-fluid"
                                loading="lazy"
                            >

                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <span class="project-category">
                                        Laravel Institutional Platform
                                    </span>

                                    <h4>NUST Sharing Network</h4>
                                </div>

                                <div class="portfolio-actions">
                                    <a
                                        href="{{ asset('templates/assets/img/portfolio/portfolio-1.webp') }}"
                                        class="glightbox portfolio-link"
                                        aria-label="Preview NUST Sharing Network"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                    </a>

                                    <a
                                        href="https://github.com/Umersaleem98/Products_donations_UAO"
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
                                A role-based product donation and request management
                                platform developed for NUST. It connects donors and
                                beneficiaries through controlled approval workflows,
                                product management, request tracking, and dedicated
                                administrative dashboards.
                            </p>
                        </div>

                        <div class="portfolio-meta">
                            <div class="project-tags">
                                <span class="tag">Laravel</span>
                                <span class="tag">Role-Based System</span>
                                <span class="tag">Workflow</span>
                            </div>

                            <div class="project-year">
                                Featured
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
                                src="{{ asset('templates/assets/img/portfolio/portfolio-2.webp') }}"
                                alt="FixIt Pro services marketplace"
                                class="img-fluid"
                                loading="lazy"
                            >

                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <span class="project-category">
                                        Service Marketplace
                                    </span>

                                    <h4>FixIt Pro</h4>
                                </div>

                                <div class="portfolio-actions">
                                    <a
                                        href="{{ asset('templates/assets/img/portfolio/portfolio-2.webp') }}"
                                        class="glightbox portfolio-link"
                                        aria-label="Preview FixIt Pro"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                    </a>

                                    <a
                                        href="https://github.com/Umersaleem98?tab=repositories"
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
                                A multi-role services marketplace connecting service
                                seekers with verified providers. The system includes
                                provider verification, service requests, document
                                management, profile workflows, status tracking, and
                                role-based administrative controls.
                            </p>
                        </div>

                        <div class="portfolio-meta">
                            <div class="project-tags">
                                <span class="tag">Laravel</span>
                                <span class="tag">Marketplace</span>
                                <span class="tag">Verification</span>
                            </div>

                            <div class="project-year">
                                Advanced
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
                                src="{{ asset('templates/assets/img/portfolio/portfolio-3.webp') }}"
                                alt="Construction IQ estimation and AI platform"
                                class="img-fluid"
                                loading="lazy"
                            >

                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <span class="project-category">
                                        AI-Powered Construction Platform
                                    </span>

                                    <h4>Construction IQ</h4>
                                </div>

                                <div class="portfolio-actions">
                                    <a
                                        href="{{ asset('templates/assets/img/portfolio/portfolio-3.webp') }}"
                                        class="glightbox portfolio-link"
                                        aria-label="Preview Construction IQ"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                    </a>

                                    <a
                                        href="https://github.com/Umersaleem98?tab=repositories"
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
                                An intelligent construction estimation and knowledge
                                platform designed to support document processing,
                                quotation management, structured project data, and
                                AI-assisted access to construction-related information.
                            </p>
                        </div>

                        <div class="portfolio-meta">
                            <div class="project-tags">
                                <span class="tag">Laravel</span>
                                <span class="tag">AI Integration</span>
                                <span class="tag">Analytics</span>
                            </div>

                            <div class="project-year">
                                AI System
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
                                src="{{ asset('templates/assets/img/portfolio/portfolio-4.webp') }}"
                                alt="TeamFlow CRM management dashboard"
                                class="img-fluid"
                                loading="lazy"
                            >

                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <span class="project-category">
                                        Business Management Platform
                                    </span>

                                    <h4>TeamFlow CRM</h4>
                                </div>

                                <div class="portfolio-actions">
                                    <a
                                        href="{{ asset('templates/assets/img/portfolio/portfolio-4.webp') }}"
                                        class="glightbox portfolio-link"
                                        aria-label="Preview TeamFlow CRM"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                    </a>

                                    <a
                                        href="https://github.com/Umersaleem98?tab=repositories"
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
                                A responsive CRM application featuring multi-role
                                access, account approval, team management, task
                                assignment, attendance tracking, reports, activity
                                logs, analytics dashboards, and persistent sessions.
                            </p>
                        </div>

                        <div class="portfolio-meta">
                            <div class="project-tags">
                                <span class="tag">React</span>
                                <span class="tag">CRM</span>
                                <span class="tag">Dashboard</span>
                            </div>

                            <div class="project-year">
                                Frontend System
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
                                src="{{ asset('templates/assets/img/portfolio/portfolio-5.webp') }}"
                                alt="Online mock test and examination portal"
                                class="img-fluid"
                                loading="lazy"
                            >

                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <span class="project-category">
                                        Examination Management System
                                    </span>

                                    <h4>Mock Test Portal</h4>
                                </div>

                                <div class="portfolio-actions">
                                    <a
                                        href="{{ asset('templates/assets/img/portfolio/portfolio-5.webp') }}"
                                        class="glightbox portfolio-link"
                                        aria-label="Preview Mock Test Portal"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                    </a>

                                    <a
                                        href="https://github.com/Umersaleem98?tab=repositories"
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
                                A complete test preparation platform with categorized
                                examinations, timed assessments, automatic scoring,
                                answer reviews, performance history, and bulk question
                                importing through structured Excel files.
                            </p>
                        </div>

                        <div class="portfolio-meta">
                            <div class="project-tags">
                                <span class="tag">Laravel</span>
                                <span class="tag">React</span>
                                <span class="tag">Excel Import</span>
                            </div>

                            <div class="project-year">
                                Education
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
                                src="{{ asset('templates/assets/img/portfolio/portfolio-6.webp') }}"
                                alt="MERN admin management dashboard"
                                class="img-fluid"
                                loading="lazy"
                            >

                            <div class="portfolio-overlay">
                                <div class="portfolio-info">
                                    <span class="project-category">
                                        MERN Management System
                                    </span>

                                    <h4>MERN Admin Dashboard</h4>
                                </div>

                                <div class="portfolio-actions">
                                    <a
                                        href="{{ asset('templates/assets/img/portfolio/portfolio-6.webp') }}"
                                        class="glightbox portfolio-link"
                                        aria-label="Preview MERN Admin Dashboard"
                                    >
                                        <i class="bi bi-plus-lg"></i>
                                    </a>

                                    <a
                                        href="https://github.com/Umersaleem98?tab=repositories"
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
                                A full-stack administrative system with JWT-based
                                authentication, protected routes, role-based access,
                                record management, search, filtering, pagination,
                                dashboard analytics, and structured API architecture.
                            </p>
                        </div>

                        <div class="portfolio-meta">
                            <div class="project-tags">
                                <span class="tag">MERN</span>
                                <span class="tag">JWT</span>
                                <span class="tag">REST API</span>
                            </div>

                            <div class="project-year">
                                Full Stack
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
                    <h3>Explore More Development Projects</h3>

                    <p>
                        Visit my GitHub profile to explore additional repositories,
                        application experiments, framework-based projects, and
                        ongoing software development work.
                    </p>
                </div>

                <div class="col-lg-4 text-lg-end text-center">
                    <a
                        href="https://github.com/Umersaleem98?tab=repositories"
                        class="btn btn-accent"
                        target="_blank"
                        rel="noopener noreferrer"
                    >
                        <i class="bi bi-github me-2"></i>
                        View More on GitHub
                    </a>
                </div>

            </div>
        </div>
        <!-- End Portfolio CTA -->

    </div>

</section>
<!-- /Portfolio Section -->
