<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login – Singur CMS</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap 5 -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body{
  font-family: 'Inter', sans-serif;
  background: radial-gradient(circle at top, #0ea5e9, #020617 60%);
  min-height: 100vh;
  color:#e5e7eb;
}
.card-glass{
  background: rgba(17,24,39,.85);
  backdrop-filter: blur(12px);
  border-radius: 20px;
  box-shadow: 0 25px 50px rgba(0,0,0,.5);
}
.btn-main{
  background: linear-gradient(135deg,#22d3ee,#0ea5e9);
  color:#020617;
  font-weight:700;
  border:none;
  padding:12px;
  border-radius:12px;
}
.form-control{
  background:#020617;
  border:1px solid #334155;
  color:#e5e7eb;
}
.form-control:focus{
  background:#020617;
  color:#e5e7eb;
  border-color:#22d3ee;
  box-shadow:none;
}
.form-control::placeholder {
  color: #64748b;
}
.form-label {
  color: #94a3b8;
  font-weight: 500;
}
.error-box{
  background:#3f1d1d;
  color:#fecaca;
  border-radius:10px;
  padding:10px;
  text-align:center;
}
.brand{
  font-size:22px;
  font-weight:800;
  color: #22d3ee;
}
.brand small{
  color: #94a3b8;
}
.remind-me-container {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-top: 8px;
}
.remind-me-container input[type="checkbox"] {
  width: 18px;
  height: 18px;
  accent-color: #22d3ee;
  border: 2px solid #64748b;
  cursor: pointer;
}
.remind-me-container input[type="checkbox"]:checked {
  background-color: #22d3ee;
  border-color: #22d3ee;
}
.remind-me-container label {
  color: #cbd5e1;
  font-size: 14px;
  margin: 0;
  cursor: pointer;
  user-select: none;
}
.remind-me-container label:hover {
  color: #e2e8f0;
}
.text {
  color: #94a3b8;
}
a {
  color: #22d3ee !important;
}
a:hover {
  color: #0ea5e9 !important;
}
</style>
</head>

<body>

<div class="container d-flex align-items-center justify-content-center" style="min-height:100vh">

  <div class="col-md-4 col-sm-10">
    <div class="card card-glass p-4">

      <div class="text-center mb-4">
        <div class="brand">⚡ Singur Energy Station</div>
        <small class="text">Customer Management System</small>
      </div>

      <?php if(isset($_GET['error'])): ?>
        <div class="error-box mb-3">
          Invalid mobile number or password
        </div>
      <?php endif; ?>

      <?php if(isset($_SESSION['login_message'])): ?>
        <div class="alert alert-info mb-3"><?= htmlspecialchars($_SESSION['login_message']) ?></div>
        <?php unset($_SESSION['login_message']); ?>
      <?php endif; ?>

      <form method="POST" action="login_action.php">

        <div class="mb-3">
          <label class="form-label">Mobile Number</label>
          <input type="text" name="mobile" class="form-control" placeholder="98XXXXXXXXX" required>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
        </div>

        <!-- Remind Me Checkbox -->
        <div class="remind-me-container">
          <input type="checkbox" id="remind_me" name="remind_me" value="1">
          <label for="remind_me">Remind me to logout</label>
        </div>

        <button type="submit" class="btn btn-main w-100 mt-3">
          Login to Dashboard
        </button>

      </form>

      <div class="text-center mt-4">
        <a href="index.php" class="text-decoration-none">
          ← Back to Home
        </a>
      </div>

    </div>
  </div>

</div>

<script>
// Auto-focus mobile input
document.querySelector('input[name="mobile"]').focus();

// Remember checkbox state (optional - using localStorage)
const remindMeCheckbox = document.getElementById('remind_me');
const savedState = localStorage.getItem('remind_me');
if (savedState === 'true') {
  remindMeCheckbox.checked = true;
}

remindMeCheckbox.addEventListener('change', function() {
  localStorage.setItem('remind_me', this.checked);
});
</script>

</body>
</html>