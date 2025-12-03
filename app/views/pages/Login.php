<?php
// Load fonts used in posts (same logic from your dashboard)
$fonts = [];
if (!empty($posts)) {
    foreach ($posts as $post) {
        if (!empty($post['font_family'])) {
            $fonts[] = $post['font_family'];
        }
    }
}
$fonts = array_unique($fonts);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - BlogFlow</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<!-- Load Google Fonts dynamically -->
<?php foreach ($fonts as $font): 
    $fontName = trim(explode(',', $font)[0]);
    $fontNameForLink = str_replace(' ', '+', $fontName);
?>
<link href="https://fonts.googleapis.com/css2?family=<?= $fontNameForLink ?>&display=swap" rel="stylesheet">
<?php endforeach; ?>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    user-select: none;
    -webkit-user-select: none;
    -moz-user-select: none;
    -ms-user-select: none;
}

/* Apply dynamic font globally */
body, input, button, h1, h2, p, label {
  font-family: 
    <?php foreach ($fonts as $font): 
        $main = trim(explode(',', $font)[0]);
        echo "'{$main}', ";
    endforeach; ?>
    'Inter', 'Poppins', sans-serif;
}

.auth-shell {
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  background: radial-gradient(circle at top, #1d3b74 0%, #0a1330 45%, #020617 100%);
  padding: 2rem;
  position: relative;
  overflow: hidden;
}

.auth-shell::before {
  content: '';
  position: absolute;
  width: 500px;
  height: 500px;
  background: rgba(255, 255, 255, 0.05);
  border-radius: 50%;
  top: -150px;
  left: -150px;
}

.auth-shell::after {
  content: '';
  position: absolute;
  width: 300px;
  height: 300px;
  background: rgba(255, 255, 255, 0.03);
  border-radius: 50%;
  bottom: -100px;
  right: -100px;
}

.auth-card {
  width: min(460px, 100%);
  background: rgba(6, 12, 30, 0.9);
  border-radius: 28px;
  padding: 2.5rem;
  box-shadow: 0 30px 60px rgba(2, 6, 23, 0.65);
  border: 1px solid rgba(59,130,246,0.25);
  color: #e2e8f0;
  position: relative;
  z-index: 2;
}

.auth-brand {
  text-align: center;
  margin-bottom: 2.5rem;
}

.auth-brand h1 {
  font-size: 2rem;
  color: #ffffff;
  font-weight: 700;
  margin-bottom: 0.5rem;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 0.75rem;
}

.auth-brand h1 i {
  font-size: 2.5rem;
  color: #3b82f6;
}

.auth-brand p {
  color: #cbd5e1;
  font-size: 1rem;
}

.alert {
  padding: 1rem;
  border-radius: 10px;
  margin-bottom: 1.5rem;
  font-size: 0.95rem;
}

.alert.error {
  background: rgba(239,68,68,0.15);
  color: #fecaca;
  border-left: 4px solid #ef4444;
}

.alert.success {
  background: rgba(34,197,94,0.15);
  color: #bbf7d0;
  border-left: 4px solid #22c55e;
}

.auth-form {
  display: flex;
  flex-direction: column;
  gap: 1.25rem;
}

.form-group {
  display: flex;
  flex-direction: column;
  gap: 0.5rem;
}

.input-label {
  font-size: 0.95rem;
  color: #cbd5e1;
  font-weight: 500;
}

.input-field {
  position: relative;
  display: flex;
  align-items: center;
  background: rgba(15,23,42,0.8);
  border: 1px solid rgba(59,130,246,0.25);
  border-radius: 14px;
  padding: 0 1rem;
  transition: all 0.3s ease;
}

.input-field:focus-within {
  border-color: #3b82f6;
  background: rgba(15,23,42,0.9);
}

.input-field i {
  color: #94a3b8;
  font-size: 1.1rem;
}

.input-field input {
  width: 100%;
  border: none;
  background: transparent;
  color: #f8fafc;
  padding: 0.95rem 0.75rem;
  font-size: 1rem;
  outline: none;
}

.input-field input::placeholder {
  color: #64748b;
}

.eye-btn {
  background: none;
  border: none;
  color: #94a3b8;
  cursor: pointer;
  padding: 0.5rem;
  transition: color 0.3s ease;
}

.eye-btn:hover {
  color: #3b82f6;
}

.primary-btn {
  margin-top: 0.5rem;
  border: none;
  border-radius: 16px;
  padding: 1rem;
  background: linear-gradient(135deg, #3b82f6, #6366f1);
  color: white;
  font-weight: 600;
  font-size: 1.05rem;
  cursor: pointer;
  transition: all 0.3s ease;
}

.primary-btn:hover {
  transform: translateY(-2px);
  box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
}

.primary-btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
  transform: none;
}

.switch-text {
  margin-top: 1.5rem;
  text-align: center;
  color: #94a3b8;
  font-size: 0.95rem;
}

.switch-text a {
  color: #93c5fd;
  font-weight: 600;
  text-decoration: none;
}

.switch-text a:hover {
  text-decoration: underline;
}

@media (max-width: 640px) {
  .auth-card {
    padding: 2rem;
  }
  
  .auth-brand h1 {
    font-size: 1.75rem;
  }
}
</style>

<script>
function togglePassword() {
    const input = document.getElementById("password");
    const icon = document.getElementById("eyeIcon");
    if (input.type === "password") {
        input.type = "text";
        icon.className = "fa fa-eye-slash";
    } else {
        input.type = "password";
        icon.className = "fa fa-eye";
    }
}
</script>

</head>
<body>

<div class="auth-shell">
  <div class="auth-card">
    <div class="auth-brand">
      <h1>
        <i class="fas fa-blog"></i>
        BlogFlow
      </h1>
      <p>Sign in to continue</p>
    </div>

    <?php if (!empty($error)): ?>
      <div class="alert error"><?= $error ?></div>
    <?php endif; ?>

    <?php if (!empty($success)): ?>
      <div class="alert success"><?= $success ?></div>
    <?php endif; ?>

    <form action="/" method="POST" class="auth-form">
      <div class="form-group">
        <label class="input-label">Username or Email</label>
        <div class="input-field">
          <i class="fa fa-user"></i>
          <input 
            type="text" 
            name="username"
            placeholder="Enter username or email"
            required
          />
        </div>
      </div>

      <div class="form-group">
        <label class="input-label">Password</label>
        <div class="input-field">
          <i class="fa fa-lock"></i>
          <input
            id="password"
            type="password"
            name="password"
            placeholder="Enter password"
            required
          />
          <button type="button" class="eye-btn" onclick="togglePassword()">
            <i id="eyeIcon" class="fa fa-eye"></i>
          </button>
        </div>
      </div>

      <button type="submit" class="primary-btn">
        Login
      </button>
    </form>

    <p class="switch-text">
      Don't have an account?
      <a href="/auth/register">Create one</a>
    </p>
  </div>
</div>

</body>
</html>
