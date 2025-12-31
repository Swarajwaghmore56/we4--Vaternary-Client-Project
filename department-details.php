<?php include('config.php'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Department Details - <?php echo $websitename; ?></title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Clinic
  * Template URL: https://bootstrapmade.com/clinic-bootstrap-template/
  * Updated: Jul 23 2025 with Bootstrap v5.3.7
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->
</head>

<body class="department-details-page">

   <?php include('header.php'); ?>

  <main class="main">

    <!-- Page Title -->
    <div class="page-title">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1 class="heading-title">Department Details</h1>
              <p class="mb-0">
                Highly contagious viral infection affecting cloven-hoofed animals, characterized by fever, oral lesions, and hoof blisters, requiring strict biosecurity measures and timely vaccination for effective control.
              </p>
            </div>
          </div>
        </div>
      </div>
      <nav class="breadcrumbs">
        <div class="container">
          <ol>
            <li><a href="index.php">Home</a></li>
            <li class="current">Department Details</li>
          </ol>
        </div>
      </nav>
    </div><!-- End Page Title -->

    <!-- Department Details Section -->
    <section id="department-details" class="department-details section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row">
          <div class="col-xl-6 col-lg-7">
            <div class="department-hero" data-aos="fade-right" data-aos-delay="200">
              <div class="badge-wrap">
                <span class="specialty-badge">Veterinary</span>
              </div>
              <h1 class="department-title">Advanced Veterinary Care</h1>
              <p class="department-intro">skilled veterinary team and a commitment to excellence, we ensure that every pet and livestock animal receives precise, reliable, and compassionate care — helpig them live healthier, happier, and longer lives.</p>

              <div class="key-highlights">
                <div class="highlight-item">
                  <span class="highlight-number">24/7</span>
                  <span class="highlight-text">Emergency Veterinary</span>
                </div>
                <div class="highlight-item">
                  <span class="highlight-number">15+</span>
                  <span class="highlight-text">Specialist Veterinary</span>
                </div>
                <div class="highlight-item">
                  <span class="highlight-number">95%</span>
                  <span class="highlight-text">Patient Satisfaction</span>
                </div>
              </div>

              <div class="action-group">
                <a href="appointment.php" class="btn-primary">Schedule Consultation</a>
                <a href="services.php" class="btn-secondary">
                  <span>View All Services</span>
                  <i class="bi bi-arrow-right"></i>
                </a>
              </div>
            </div>
          </div>

          <div class="col-xl-6 col-lg-5">
            <div class="department-visual" data-aos="fade-left" data-aos-delay="300">
              <div class="image-container">
                <img src="assets/img/health/vd2.webp" alt="Neurology Department" class="img-fluid primary-image">
                <div class="floating-card" data-aos="zoom-in" data-aos-delay="500">
                  <div class="card-icon">
                    <i class="bi bi-brain"></i>
                  </div>
                  <div class="card-content">
                    <h4>FMD Experts</h4>
                    <p>Comprehensive Veterinary  assessment and treatment</p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="services-overview" data-aos="fade-up" data-aos-delay="400">
          <div class="row justify-content-center">
            <div class="col-lg-8">
              <div class="overview-header">
                <h3>Our Veterinary Services</h3>
                <p>Our team of expert veterinarians provides advanced diagnostics, modern surgical solutions, preventive wellness programs, and specialized treatments for both pets and livestock.</p>
              </div>
            </div>
          </div>

          <div class="row gy-4 services-grid">
            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="500">
              <div class="service-item">
                <div class="service-icon">
                  <i class="bi bi-lightning-charge"></i>
                </div>
                <h4>Skin, Allergy & Parasite Control</h4>
                <p>Nulla porttitor accumsan tincidunt. Cras ultricies ligula sed magna dictum porta.</p>
              </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="550">
              <div class="service-item">
                <div class="service-icon">
                  <i class="bi bi-search"></i>
                </div>
                <h4>Diagnostic Imaging</h4>
                <p>Pellentesque habitant morbi tristique senectus et netus et malesuada fames ac turpis.</p>
              </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="600">
              <div class="service-item">
                <div class="service-icon">
                  <i class="bi bi-heart-pulse"></i>
                </div>
                <h4>Stroke Prevention</h4>
                <p>Donec sollicitudin molestie malesuada. Proin eget tortor risus cras ultricies ligula.</p>
              </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="650">
              <div class="service-item">
                <div class="service-icon">
                  <i class="bi bi-person-gear"></i>
                </div>
                <h4>Movement Disorders</h4>
                <p>Vestibulum ac diam sit amet quam vehicula elementum sed sit amet dui.</p>
              </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="700">
              <div class="service-item">
                <div class="service-icon">
                  <i class="bi bi-moon"></i>
                </div>
                <h4>Sleep Disorders</h4>
                <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit sed do eiusmod tempor.</p>
              </div>
            </div>

            <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="750">
              <div class="service-item">
                <div class="service-icon">
                  <i class="bi bi-shield-check"></i>
                </div>
                <h4>Memory Care</h4>
                <p>Mauris blandit aliquet elit, eget tincidunt nibh pulvinar a vestibulum ac diam.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="expert-care-section" data-aos="fade-up" data-aos-delay="800">
          <div class="row align-items-center">
            <div class="col-lg-5" data-aos="fade-right" data-aos-delay="900">
              <div class="expert-image">
                <img src="assets/img/health/neurology-4.webp" alt="Neurological Expert" class="img-fluid">
              </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left" data-aos-delay="900">
              <div class="expert-content">
                <h3>Leading Neurological Expertise</h3>
                <p class="lead">Vivamus magna justo, lacinia eget consectetur sed, convallis at tellus. Sed porttitor lectus nibh donec rutrum congue leo eget malesuada.</p>

                <div class="expertise-list">
                  <div class="expertise-item">
                    <i class="bi bi-check2"></i>
                    <span>Board-certified neurologists and neurosurgeons</span>
                  </div>
                  <div class="expertise-item">
                    <i class="bi bi-check2"></i>
                    <span>State-of-the-art diagnostic equipment and facilities</span>
                  </div>
                  <div class="expertise-item">
                    <i class="bi bi-check2"></i>
                    <span>Comprehensive care from diagnosis to rehabilitation</span>
                  </div>
                  <div class="expertise-item">
                    <i class="bi bi-check2"></i>
                    <span>Personalized treatment plans for every patient</span>
                  </div>
                </div>

                <div class="contact-info">
                  <div class="contact-item">
                    <i class="bi bi-telephone"></i>
                    <div>
                      <span class="contact-label">Emergency Neurology</span>
                      <span class="contact-value">+1 (555) 234-5678</span>
                    </div>
                  </div>
                  <div class="contact-item">
                    <i class="bi bi-calendar-check"></i>
                    <div>
                      <span class="contact-label">Appointments</span>
                      <span class="contact-value">Mon - Fri, 8:00 AM - 6:00 PM</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </section><!-- /Department Details Section -->

  </main>

  <?php include('footer.php'); ?>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>