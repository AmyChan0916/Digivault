<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Home | Digivault</title>
<?php require_once '../../includes/links.php'; ?>
<?php require_once '../../includes/session.php'; ?>

<style> 
  body, html {
    height: 100%;
    margin: 0;
    overflow-x: hidden; /* Hide horizontal scroll */
    font-family: 'Poppins', sans-serif;
    background-color: #f4f4f4;
  }

  /* Make navbar & sidebar sticky */
  .main-header {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1030;
  }

  .main-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    height: 100%;
    z-index: 1020;
    overflow-y: auto;
  }

  /*Adjust content to prevent overlap */
  .content-wrapper {
    margin-top: 60px; /* navbar height */
    margin-left: 250px; /* sidebar width */
    background: #fff;
    min-height: 100vh;
    overflow-y: auto; 
    padding-bottom: 50px;
  }

  /* Info section with background image */
  .info-section {
    background: url('../../dist/img/library_bg.jpg') center/cover no-repeat;
    padding: 100px 20px;
    text-align: center;
    color: white;
    position: relative;
  }

  .info-section::before {
    content: '';
    position: absolute;
    inset: 0;
    background-color: rgba(0, 0, 0, 0.6);
  }

  .info-content {
    position: relative;
    z-index: 2;
    max-width: 800px;
    margin: auto;
  }

  .info-content img {
    width: 200px;
    height: auto;
    border-radius: 50%;
    margin-bottom: 20px;
  }

  .info-content h1 {
    font-size: 2.5rem;
    color: #fff;
    font-weight: 700;
  }

  .info-content p {
    font-size: 1.2rem;
    color: #f0f0f0;
    margin-top: 15px;
  }

  /* About section */
  .about-section {
    padding: 60px 30px;
    text-align: center;
  }

  .about-section h2 {
    color: #bb2d2d;
    margin-bottom: 20px;
    font-size: 2rem;
  }

  .about-section p {
    color: #333;
    font-size: 1.1rem;
    max-width: 900px;
    margin: 0 auto;
    line-height: 1.6;
  }

  /* Features Section */
  .features-section {
    padding: 60px 20px;
    background: #fafafa;
    text-align: center;
  }

  .features-section h2 {
    color: #bb2d2d;
    font-size: 2rem;
    margin-bottom: 40px;
  }

  .features-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 30px;
  }

  .feature-card {
    background: white;
    border-radius: 15px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
    width: 250px;
    padding: 30px 20px;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
  }

  .feature-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  }

  .feature-card img {
    width: 80px;
    height: 80px;
    margin-bottom: 15px;
  }

  .feature-card h3 {
    color: #bb2d2d;
    font-size: 1.3rem;
    margin-bottom: 10px;
  }

  .feature-card p {
    color: #555;
    font-size: 1rem;
    line-height: 1.5;
  }
</style>
</head>

<body class="hold-transition layout-fixed">
<div class="wrapper">

  <?php require_once '../../includes/navbar.php'; ?>
  <?php require_once '../../includes/sidebar.php'; ?>

  <div class="content-wrapper">
    <!-- HERO / INTRO -->
    <section class="info-section">
      <div class="info-content">
        <img src="../../dist/img/a.png" alt="Digivault Logo">
        <h1>Welcome to Digivault</h1>
        <p>Your trusted digital library search platform – connecting readers, researchers, and learners to a vast world of knowledge with just a few clicks.</p>
      </div>
    </section>

    <!-- ABOUT -->
    <section class="about-section">
      <h2>About Digivault</h2>
      <p>
        Digivault (Digital Library Search) is an online library management and book search system designed to make information access faster and more efficient.
        Users can browse available books, check author details, and view availability instantly. 
        Whether you're a student, teacher, or lifelong learner, Digivault is here to make knowledge discovery easier and smarter.
      </p>
    </section>

    <!-- FEATURES -->
    <section class="features-section">
      <h2>Explore Our Features</h2>
      <div class="features-container">
        <div class="feature-card">
          <h3>Books Collection</h3>
          <p>Access a wide range of books across various genres and disciplines, from fiction to academic references.</p>
        </div>

        <div class="feature-card">
          <h3>Academic Journals</h3>
          <p>Find peer-reviewed journals and articles to support your research and enhance your studies.</p>
        </div>

        <div class="feature-card">
          <h3>Research Papers</h3>
          <p>Explore published research, theses, and dissertations available for online viewing and download.</p>
        </div>

        <div class="feature-card">
          <h3>E-Resources</h3>
          <p>Enjoy digital copies, eBooks, and multimedia learning resources accessible anytime, anywhere.</p>
        </div>

        <div class="feature-card">
          <h3>Smart Search</h3>
          <p>Quickly find what you need with intelligent search filters for title, author, and availability.</p>
        </div>
      </div>
    </section>
  </div>

  <?php require '../../includes/footer.php'; ?>
  <?php require '../../includes/scripts.php'; ?>

</div>
</body>
</html>
