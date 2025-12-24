<style>
  @import url("https://fonts.googleapis.com/css?family=Roboto:400,400i,700");
  
  * {
    font-family: 'Roboto', sans-serif;
  }

  /* WhatsApp Button Styles */
  button.wh-ap-btn {
    outline: none;
    width: 45px; /* smaller width */
    height: 45px; /* smaller height */
    border: 0;
    background-color: #2ecc71;
    padding: 0;
    border-radius: 100%;
    box-shadow: 0 1px 3px rgba(0,0,0,0.12), 0 1px 2px rgba(0,0,0,0.24);
    cursor: pointer;
    transition: opacity 0.3s, background 0.3s, box-shadow 0.3s;
    position: relative; /* for tooltip */
  }

  button.wh-ap-btn::after {
    content: '';
    background-image: url('//i.imgur.com/cAS6qqn.png');
    background-position: center center;
    background-repeat: no-repeat;
    background-size: 40%; /* smaller icon */
    width: 100%;
    height: 100%;
    display: block;
    opacity: 1;
  }

  button.wh-ap-btn:hover {
    opacity: 1;
    background-color: #20bf6b;
    box-shadow: 0 3px 6px rgba(0,0,0,0.16), 0 3px 6px rgba(0,0,0,0.23);
  }

  /* Tooltip */
  button.wh-ap-btn::before {
    content: 'Whatsapp';
    display: block;
    position: absolute;
    margin-left: -90px; /* moved left so tooltip is visible on right */
    margin-top: 10px;
    height: 25px;
    background-color: #333;
    color: #fff;
    border-radius: 3px;
    width: 100px;
    opacity: 0;
    padding: 5px 10px 5px 10px;
    transition: opacity 0.4s, width 0.4s, padding 0.5s;
  }

  .wh-fixed > a:hover button.wh-ap-btn::before {
    opacity: 1;
  }

  /* Positioning container */
  .wh-api {
    position: fixed;
    bottom: 65px;
    right: 15px;
    z-index: 1000;
  }

  .wh-fixed {
    margin-left: 0;
    margin-bottom: 0;
  }

  .wh-fixed > a {
    display: block;
    text-decoration: none;
  }
</style>

<div class="wh-api">
  <div class="wh-fixed">
    <a href="https://api.whatsapp.com/send?phone=923122096659&text=Hi!%20I%20have%20a%20question%20about%20your%20services/products.">
      <button class="wh-ap-btn"></button>
    </a>
    <!-- No visible text here -->
  </div> 
</div>


<footer id="footer" class="footer">

  <div class="container footer-top">
    <div class="row gy-4">

      <!-- About -->
      <div class="col-lg-5 col-md-12 footer-about">
        <a href="index.html" class="logo d-flex align-items-center">
          <span class="sitename">
            <b>Candy</b><span style="color: #FF4D4F;">Code&Coffee</span>
          </span>
        </a>
        <p>
          Full Stack Web Developer with strong experience in Laravel, PHP,
          MySQL, Bootstrap, and modern frontend technologies. Passionate
          about building scalable, secure, and user-friendly web
          applications for real-world impact.
        </p>

        <div class="social-links d-flex mt-4">
          <a href="https://github.com/Umersaleem98?tab=repositories" target="_blank">
            <i class="bi bi-github"></i>
          </a>
          <a href="https://www.linkedin.com/in/umer-saleem-4154ba1ba/" target="_blank">
            <i class="bi bi-linkedin"></i>
          </a>
          <a href="mailto:umer.saleem.abbasi109@gmail.com">
            <i class="bi bi-envelope"></i>
          </a>
        </div>
      </div>

      <!-- Quick Links -->
      <div class="col-lg-2 col-6 footer-links">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="#hero">Home</a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#portfolio">Projects</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
      </div>

      <!-- Services -->
      <div class="col-lg-2 col-6 footer-links">
        <h4>Services</h4>
        <ul>
          <li><a href="#services">Laravel Development</a></li>
          <li><a href="#services">Backend APIs</a></li>
          <li><a href="#services">Admin Dashboards</a></li>
          <li><a href="#services">Database Design</a></li>
          <li><a href="#services">Frontend UI</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="col-lg-3 col-md-12 footer-contact text-center text-md-start">
        <h4>Contact</h4>
        <p>Islamabad, Pakistan</p>

        <p class="mt-3">
          <strong>Phone:</strong>
          <span>+92 312 2096659</span>
        </p>

        <p>
          <strong>Email:</strong>
          <span>umer.saleem.abbasi109@gmail.com</span>
        </p>
      </div>

    </div>
  </div>

  <!-- Copyright -->
  <div class="container copyright text-center mt-4">
    <p>
      © <span>Copyright</span>
      <strong class="px-1 sitename">Umer Saleem</strong>
      <span>All Rights Reserved</span>
    </p>
  </div>

</footer>

<!-- Scroll Top -->
<a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
    class="bi bi-arrow-up-short"></i></a>

<!-- Preloader -->
<div id="preloader"></div>

<!-- Vendor JS Files -->
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/typed.js/typed.umd.js"></script>
<script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
<script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
<script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

<!-- Main JS File -->
<script src="assets/js/main.js"></script>
