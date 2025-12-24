<!-- Contact Section -->
<section id="contact" class="contact section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <span class="subtitle">Contact</span>
    <h2>Contact</h2>
    <p>
      Feel free to reach out for job opportunities, freelance projects,
      collaborations, or any professional inquiries. I’m always open
      to discussing how I can contribute to your team or project.
    </p>
  </div>
  <!-- End Section Title -->

  <div class="container">
    <div class="row gy-4">

      <!-- Contact Info -->
      <div class="col-lg-4">

        <div class="info-item">
          <div class="icon-wrapper">
            <i class="bi bi-geo-alt"></i>
          </div>
          <div>
            <h3>Location</h3>
            <p>Islamabad, Pakistan</p>
          </div>
        </div>

        <div class="info-item">
          <div class="icon-wrapper">
            <i class="bi bi-telephone"></i>
          </div>
          <div>
            <h3>Call / WhatsApp</h3>
            <p>+92 312 2096659</p>
          </div>
        </div>

        <div class="info-item">
          <div class="icon-wrapper">
            <i class="bi bi-envelope"></i>
          </div>
          <div>
            <h3>Email</h3>
            <p>umer.saleem.abbasi109@gmail.com</p>
          </div>
        </div>

      </div>

      <!-- Contact Form -->
      <div class="col-lg-8">
        <form action="forms/contact.php" method="post" class="php-email-form">

          <div class="row gy-4">

            <div class="col-md-6">
              <input
                type="text"
                name="name"
                class="form-control"
                placeholder="Your Name"
                required>
            </div>

            <div class="col-md-6">
              <input
                type="email"
                name="email"
                class="form-control"
                placeholder="Your Email"
                required>
            </div>

            <div class="col-md-12">
              <input
                type="text"
                name="subject"
                class="form-control"
                placeholder="Subject"
                required>
            </div>

            <div class="col-md-12">
              <textarea
                name="message"
                class="form-control"
                rows="6"
                placeholder="Write your message here..."
                required></textarea>
            </div>

            <div class="col-md-12 text-center">
              <div class="loading">Sending message...</div>
              <div class="error-message"></div>
              <div class="sent-message">
                Thank you for reaching out! I’ll get back to you shortly.
              </div>

              <button type="submit">Send Message</button>
            </div>

          </div>

        </form>
      </div>

    </div>
  </div>

</section>
<!-- End Contact Section -->
