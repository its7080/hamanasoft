<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Singur Energy Station – CMS</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body{
  font-family: 'Inter', sans-serif;
  background: radial-gradient(circle at top, #0ea5e9, #020617 60%);
  color: #e5e7eb;
  min-height: 100vh;
}
.hero{
  padding: 100px 0;
}
.card-glass{
  background: rgba(17,24,39,.92);           /* darker for better contrast */
  border-radius: 20px;
  box-shadow: 0 20px 40px rgba(0,0,0,.4);
  backdrop-filter: blur(10px);
  color: #f1f5f9;
}
.card-glass p,
.card-glass .text {
  color: #cbd5e1;
}
.card-glass h5 {
  color: #e0f2fe;
}
.feature-icon{
  width: 48px;
  height: 48px;
  background: linear-gradient(135deg,#22d3ee,#0ea5e9);
  color:#020617;
  border-radius: 14px;
  display:flex;
  align-items:center;
  justify-content:center;
  font-weight:900;
}
.btn-main{
  background: linear-gradient(135deg,#22d3ee,#0ea5e9);
  color:#020617;
  border:none;
  font-weight:700;
  padding:14px 28px;
  border-radius:14px;
}
.btn-main:hover{
  opacity:.9;
}
.badge-lite{
  background:#0ea5e9;
}
.footer{
  opacity:.7;
}

/* New: Help contact bar */
.help-contact {
  /* background: rgba(15, 23, 42, 0.75); */
  backdrop-filter: blur(8px);
  border-bottom: 1px solid rgba(34, 211, 238, 0.15);
  color: #e0f2fe;
  font-size: 0.95rem;
  padding: 8px 0;
  text-align: center;
  font-weight: 500;
}
.help-contact a {
  color: #38bdf8;
  text-decoration: none;
}
.help-contact a:hover {
  color: #7dd3fc;
  text-decoration: underline;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark navbar-expand-lg px-4">
  <a class="navbar-brand fw-bold" href="#">
    ⚡ Singur Energy Station
  </a>
  <!-- HELP CONTACT BAR – added here -->
<div class="help-contact">
  For Help call <strong>+91 7059141480</strong> • 
  E-mail <a href="mailto:am7059141480@gmail.com">am7059141480@gmail.com</a> • 
  Anupam Manna
</div>
  <div class="ms-auto">
    <a href="login.php" class="btn btn-outline-info">Login</a>
  </div>
</nav>



<!-- HERO SECTION -->
<section class="hero text-center">
  <div class="container">
    <span class="badge badge-lite mb-3">Vehicle Renewal Management</span>
    <h1 class="display-5 fw-bold mt-3">
      Smart Customer Management<br>
      <span style="color:#22d3ee">with Auto Renewal Reminders</span>
    </h1>
    <p class="lead mt-3">
      Manage customers, track vehicle documents, and send SMS & WhatsApp
      reminders from one simple dashboard.
    </p>

    <div class="mt-4">
      <a href="login.php" class="btn btn-main me-2">
        Login to Dashboard
      </a>
      <span class="text">No app • No complexity</span>
    </div>
  </div>
</section>

<!-- FEATURES -->
<section class="pb-5">
  <div class="container">
    <div class="row g-4 justify-content-center">

      <div class="col-md-3">
        <div class="card card-glass p-4 h-100">
          <div class="feature-icon mb-3">👥</div>
          <h5 class="fw-bold">Customer Management</h5>
          <p class="text">
            Add, edit, and manage customers with vehicle details easily.
          </p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card card-glass p-4 h-100">
          <div class="feature-icon mb-3">📅</div>
          <h5 class="fw-bold">Expiry Tracking</h5>
          <p class="text">
            Insurance, PUC, Tax & Fitness expiry tracking with due alerts.
          </p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card card-glass p-4 h-100">
          <div class="feature-icon mb-3">💬</div>
          <h5 class="fw-bold">WhatsApp Reminders</h5>
          <p class="text">
            One-click WhatsApp messages – completely free & instant.
          </p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="card card-glass p-4 h-100">
          <div class="feature-icon mb-3">📩</div>
          <h5 class="fw-bold">Low-Cost SMS</h5>
          <p class="text">
            Send SMS alerts at ₹0.20/SMS with full delivery logs.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="text-center py-4 footer">
  © <?=date('Y')?> Singur Energy Station • Smart Vehicle Renewal CMS
</footer>

</body>
</html>