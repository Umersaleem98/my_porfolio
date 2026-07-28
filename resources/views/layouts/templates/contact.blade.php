<!-- Contact Section -->
<section id="contact" class="contact section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
        <span class="subtitle">Contact</span>

        <h2>Let’s Build Something Valuable</h2>

        <p>
            Have a software project, collaboration opportunity, or technical
            challenge? Share your requirements and let’s discuss how your idea
            can be transformed into a secure, scalable, and professional solution.
        </p>
    </div>
    <!-- End Section Title -->

    <div
        class="container"
        data-aos="fade-up"
        data-aos-delay="100"
    >
        <div class="row gy-4">

            <!-- Contact Information -->
            <div
                class="col-lg-4"
                data-aos="fade-right"
                data-aos-delay="200"
            >

                <div class="info-item">
                    <div class="icon-wrapper">
                        <i class="bi bi-geo-alt"></i>
                    </div>

                    <div>
                        <h3>Location</h3>
                        <p>Pakistan</p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="icon-wrapper">
                        <i class="bi bi-envelope"></i>
                    </div>

                    <div>
                        <h3>Email Me</h3>

                        <p>
                            <a href="mailto:umer.saleem.abbasi109@gmail.com">
                                umer.saleem.abbasi109@gmail.com
                            </a>
                        </p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="icon-wrapper">
                        <i class="bi bi-briefcase"></i>
                    </div>

                    <div>
                        <h3>Professional Availability</h3>

                        <p>
                            Available for software development roles,
                            freelance projects, and professional collaborations.
                        </p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="icon-wrapper">
                        <i class="bi bi-github"></i>
                    </div>

                    <div>
                        <h3>GitHub Profile</h3>

                        <p>
                            <a
                                href="https://github.com/Umersaleem98"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                github.com/Umersaleem98
                            </a>
                        </p>
                    </div>
                </div>

                <div class="info-item">
                    <div class="icon-wrapper">
                        <i class="bi bi-linkedin"></i>
                    </div>

                    <div>
                        <h3>LinkedIn Profile</h3>

                        <p>
                            <a
                                href="https://www.linkedin.com/in/umer-saleem-4154ba1ba/"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Connect on LinkedIn
                            </a>
                        </p>
                    </div>
                </div>

            </div>
            <!-- End Contact Information -->

            <!-- Contact Form -->
            <div
                class="col-lg-8"
                data-aos="fade-left"
                data-aos-delay="300"
            >
                <form
                    id="contactForm"
                    action="{{ route('contact.store') }}"
                    method="POST"
                    class="contact-form"
                >
                    @csrf

                    <div class="row gy-4">

                        <!-- Full Name -->
                        <div class="col-md-6">
                            <label
                                for="contact-name"
                                class="form-label"
                            >
                                Full Name
                            </label>

                            <input
                                type="text"
                                id="contact-name"
                                name="name"
                                class="form-control @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                placeholder="Enter your full name"
                                autocomplete="name"
                                required
                            >

                            @error('name')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label
                                for="contact-email"
                                class="form-label"
                            >
                                Email Address
                            </label>

                            <input
                                type="email"
                                id="contact-email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="Enter your email address"
                                autocomplete="email"
                                required
                            >

                            @error('email')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Phone -->
                        <div class="col-md-6">
                            <label
                                for="contact-phone"
                                class="form-label"
                            >
                                Phone Number
                                <span class="text-muted">(Optional)</span>
                            </label>

                            <input
                                type="tel"
                                id="contact-phone"
                                name="phone"
                                class="form-control @error('phone') is-invalid @enderror"
                                value="{{ old('phone') }}"
                                placeholder="Enter your phone number"
                                autocomplete="tel"
                            >

                            @error('phone')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Service -->
                        <div class="col-md-6">
                            <label
                                for="contact-service"
                                class="form-label"
                            >
                                Service Required
                            </label>

                            <select
                                id="contact-service"
                                name="service"
                                class="form-select @error('service') is-invalid @enderror"
                                required
                            >
                                <option value="" disabled @selected(!old('service'))>
                                    Select a service
                                </option>

                                <option
                                    value="Laravel Application Development"
                                    @selected(old('service') === 'Laravel Application Development')
                                >
                                    Laravel Application Development
                                </option>

                                <option
                                    value="FastAPI Backend Development"
                                    @selected(old('service') === 'FastAPI Backend Development')
                                >
                                    FastAPI Backend Development
                                </option>

                                <option
                                    value="MERN Stack Development"
                                    @selected(old('service') === 'MERN Stack Development')
                                >
                                    MERN Stack Development
                                </option>

                                <option
                                    value="Flutter App Development"
                                    @selected(old('service') === 'Flutter App Development')
                                >
                                    Flutter App Development
                                </option>

                                <option
                                    value="Software Architecture"
                                    @selected(old('service') === 'Software Architecture')
                                >
                                    Software Architecture
                                </option>

                                <option
                                    value="API Development and Integration"
                                    @selected(old('service') === 'API Development and Integration')
                                >
                                    API Development &amp; Integration
                                </option>

                                <option
                                    value="Dashboard and Web Portal"
                                    @selected(old('service') === 'Dashboard and Web Portal')
                                >
                                    Dashboard &amp; Web Portal
                                </option>

                                <option
                                    value="Maintenance and Optimization"
                                    @selected(old('service') === 'Maintenance and Optimization')
                                >
                                    Maintenance &amp; Optimization
                                </option>

                                <option
                                    value="Other"
                                    @selected(old('service') === 'Other')
                                >
                                    Other
                                </option>
                            </select>

                            @error('service')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Subject -->
                        <div class="col-12">
                            <label
                                for="contact-subject"
                                class="form-label"
                            >
                                Project Subject
                            </label>

                            <input
                                type="text"
                                id="contact-subject"
                                name="subject"
                                class="form-control @error('subject') is-invalid @enderror"
                                value="{{ old('subject') }}"
                                placeholder="Briefly describe your project"
                                required
                            >

                            @error('subject')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Message -->
                        <div class="col-12">
                            <label
                                for="contact-message"
                                class="form-label"
                            >
                                Project Details
                            </label>

                            <textarea
                                id="contact-message"
                                name="message"
                                rows="7"
                                class="form-control @error('message') is-invalid @enderror"
                                placeholder="Describe your requirements, objectives, expected features, and preferred timeline"
                                required
                            >{{ old('message') }}</textarea>

                            @error('message')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="col-12 text-center">
                            <button
                                type="submit"
                                id="contactSubmitButton"
                            >
                                <i class="bi bi-send me-2"></i>
                                Send Project Inquiry
                            </button>
                        </div>

                    </div>
                </form>
            </div>
            <!-- End Contact Form -->

        </div>
    </div>

</section>
<!-- /Contact Section -->


<!-- Success Modal -->
@if (session('success'))
    <div
        class="modal fade"
        id="contactSuccessModal"
        tabindex="-1"
        aria-labelledby="contactSuccessModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">

                <div class="modal-header border-0">
                    <h5
                        class="modal-title"
                        id="contactSuccessModalLabel"
                    >
                        Message Sent Successfully
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>
                </div>

                <div class="modal-body text-center px-4 py-4">
                    <div class="mb-3">
                        <i
                            class="bi bi-check-circle-fill text-success"
                            style="font-size: 4rem;"
                        ></i>
                    </div>

                    <h4 class="mb-3">
                        Thank You!
                    </h4>

                    <p class="mb-0">
                        {{ session('success') }}
                    </p>
                </div>

                <div class="modal-footer border-0 justify-content-center pb-4">
                    <button
                        type="button"
                        class="btn btn-success px-4"
                        data-bs-dismiss="modal"
                    >
                        Done
                    </button>
                </div>

            </div>
        </div>
    </div>
@endif


<!-- Validation Error Modal -->
@if ($errors->any())
    <div
        class="modal fade"
        id="contactErrorModal"
        tabindex="-1"
        aria-labelledby="contactErrorModalLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">

                <div class="modal-header border-0">
                    <h5
                        class="modal-title"
                        id="contactErrorModalLabel"
                    >
                        Please Check Your Information
                    </h5>

                    <button
                        type="button"
                        class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Close"
                    ></button>
                </div>

                <div class="modal-body px-4 py-4">
                    <div class="text-center mb-3">
                        <i
                            class="bi bi-exclamation-circle-fill text-danger"
                            style="font-size: 4rem;"
                        ></i>
                    </div>

                    <p class="text-center">
                        Your message could not be submitted because some
                        information requires correction.
                    </p>

                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li class="mb-2">
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="modal-footer border-0 justify-content-center pb-4">
                    <button
                        type="button"
                        class="btn btn-danger px-4"
                        data-bs-dismiss="modal"
                    >
                        Review Form
                    </button>
                </div>

            </div>
        </div>
    </div>
@endif


<!-- Automatically Display Laravel Response Modal -->
@if (session('success') || $errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if (session('success'))
                const successModalElement = document.getElementById(
                    'contactSuccessModal'
                );

                if (successModalElement) {
                    const successModal = new bootstrap.Modal(
                        successModalElement
                    );

                    successModal.show();
                }
            @elseif ($errors->any())
                const errorModalElement = document.getElementById(
                    'contactErrorModal'
                );

                if (errorModalElement) {
                    const errorModal = new bootstrap.Modal(
                        errorModalElement
                    );

                    errorModal.show();
                }
            @endif
        });
    </script>
@endif
