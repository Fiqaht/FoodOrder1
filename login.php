<?php
require_once 'includes/auth.php';
startSecureSession();

if (isset($_SESSION['username'])) {
    header("Location: menu.php");
    exit();
}

$errors = [];
$username_val = '';
$success = '';

if (isset($_GET['registered'])) $success = "Account created! Please login.";
if (isset($_GET['logged_out']))  $success = "You have been logged out successfully.";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $errors[] = "Invalid form submission. Please try again.";
    } else {
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $username_val = $username;

        if (empty($username)) $errors['username'] = "Username is required.";
        if (empty($password)) $errors['password'] = "Password is required.";

        if (empty($errors)) {
            $user = findUser($username);
            if ($user && verifyPassword($password, $user['password'])) {
                session_regenerate_id(true);
                $_SESSION['username']     = $user['username'];
                $_SESSION['logged_in_at'] = time();
                header("Location: menu.php");
                exit();
            } else {
                $errors['general'] = "Invalid username or password. Please try again.";
            }
        }
    }
}

$csrf = generateCSRF();
$pageTitle = 'Login';
include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-7 col-lg-5">

        <div class="page-header">
            <h1>Welcome Back</h1>
            <div class="accent-line"></div>
            <p>Login to order your favourite canteen meals</p>
        </div>

        <div class="card-modern p-4 p-md-5">

            <?php if ($success): ?>
                <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <span><?= htmlspecialchars($success) ?></span>
                </div>
            <?php endif; ?>

            <?php if (isset($errors['general'])): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
                    <i class="bi bi-exclamation-circle-fill fs-5"></i>
                    <span><?= htmlspecialchars($errors['general']) ?></span>
                </div>
            <?php elseif (!empty($errors) && isset($errors[0])): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
                    <i class="bi bi-exclamation-circle-fill fs-5"></i>
                    <span><?= htmlspecialchars($errors[0]) ?></span>
                </div>
            <?php endif; ?>

            <form id="loginForm" method="POST" action="login.php" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

                <!-- Username -->
                <div class="mb-4">
                    <label for="username" class="form-label">
                        <i class="bi bi-person me-1 text-warning"></i>Username
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-at"></i></span>
                        <input type="text" id="username" name="username"
                            class="form-control <?= isset($errors['username']) ? 'is-invalid' : '' ?>"
                            placeholder="Enter your username"
                            value="<?= htmlspecialchars($username_val) ?>"
                            maxlength="50" autocomplete="username" autofocus>
                        <?php if (isset($errors['username'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['username']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Password -->
                <div class="mb-4">
                    <label for="password" class="form-label">
                        <i class="bi bi-lock me-1 text-warning"></i>Password
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-key"></i></span>
                        <input type="password" id="password" name="password"
                            class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                            placeholder="Enter your password"
                            maxlength="100" autocomplete="current-password">
                        <button class="btn btn-outline-secondary border-start-0" type="button" id="togglePwd" tabindex="-1"
                            style="border-radius:0 0.75rem 0.75rem 0; border:1.5px solid #dee2e6;">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                        <?php if (isset($errors['password'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['password']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-grid mb-4">
                    <button type="submit" class="btn btn-brand btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </button>
                </div>

                <p class="text-center text-muted mb-0" style="font-size:0.9rem;">
                    Don't have an account?
                    <a href="register.php" class="fw-semibold" style="color:var(--brand-accent-dark);">Register here</a>
                </p>
            </form>
        </div>
    </div>
</div>

<script>
const form       = document.getElementById('loginForm');
const usernameIn = document.getElementById('username');
const passwordIn = document.getElementById('password');
const toggleBtn  = document.getElementById('togglePwd');
const eyeIcon    = document.getElementById('eyeIcon');

toggleBtn.addEventListener('click', () => {
    const isPwd = passwordIn.type === 'password';
    passwordIn.type = isPwd ? 'text' : 'password';
    eyeIcon.className = isPwd ? 'bi bi-eye-slash' : 'bi bi-eye';
});

function showError(input, msg) {
    input.classList.add('is-invalid');
    let fb = input.parentElement.querySelector('.invalid-feedback');
    if (!fb) { fb = document.createElement('div'); fb.className = 'invalid-feedback'; input.parentElement.appendChild(fb); }
    fb.textContent = msg;
}

form.addEventListener('submit', (e) => {
    let valid = true;
    if (!usernameIn.value.trim()) { showError(usernameIn, 'Username is required.'); valid = false; }
    if (!passwordIn.value)        { showError(passwordIn, 'Password is required.');  valid = false; }
    if (!valid) e.preventDefault();
});
</script>

<?php include 'includes/footer.php'; ?>
