<?php
require_once 'includes/auth.php';
startSecureSession();

if (isset($_SESSION['username'])) {
    header("Location: menu.php");
    exit();
}

$errors = [];
$success = '';
$username_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!validateCSRF($_POST['csrf_token'] ?? '')) {
        $errors[] = "Invalid form submission. Please try again.";
    } else {
        $username = sanitize($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm  = $_POST['confirm_password'] ?? '';
        $username_val = $username;

        if (empty($username))
            $errors['username'] = "Username is required.";
        elseif (strlen($username) < 3)
            $errors['username'] = "Username must be at least 3 characters.";
        elseif (!preg_match('/^[a-zA-Z0-9_]+$/', $username))
            $errors['username'] = "Only letters, numbers, and underscores allowed.";

        if (empty($password))
            $errors['password'] = "Password is required.";
        elseif (strlen($password) < 6)
            $errors['password'] = "Password must be at least 6 characters.";

        if (empty($confirm))
            $errors['confirm'] = "Please confirm your password.";
        elseif ($password !== $confirm)
            $errors['confirm'] = "Passwords do not match.";

        if (empty($errors)) {
            $registered = registerUser($username, $password);
            if ($registered) {
                $success = "Account created successfully! You can now <a href='login.php' class='alert-link'>login here</a>.";
                $username_val = '';
            } else {
                $errors['username'] = "Username already taken. Please choose another.";
            }
        }
    }
}

$csrf = generateCSRF();
$pageTitle = 'Create Account';
include 'includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-7 col-lg-5">

        <div class="page-header">
            <h1>Create Account</h1>
            <div class="accent-line"></div>
            <p>Join NomNom Canteen to start ordering</p>
        </div>

        <div class="card-modern p-4 p-md-5">

            <?php if ($success): ?>
                <div class="alert alert-success d-flex align-items-center gap-2 mb-4">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <span><?= $success ?></span>
                </div>
            <?php endif; ?>

            <?php if (!empty($errors) && isset($errors[0])): ?>
                <div class="alert alert-danger d-flex align-items-center gap-2 mb-4">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <span><?= htmlspecialchars($errors[0]) ?></span>
                </div>
            <?php endif; ?>

            <form id="registerForm" method="POST" action="register.php" novalidate>
                <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf) ?>">

                <!-- Username -->
                <div class="mb-4">
                    <label for="username" class="form-label">
                        <i class="bi bi-person me-1 text-warning"></i>Username
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-at"></i></span>
                        <input type="text" id="username" name="username"
                            class="form-control <?= isset($errors['username']) ? 'is-invalid' : ($username_val && !isset($errors['username']) ? 'is-valid' : '') ?>"
                            placeholder="e.g. ahmad_123"
                            value="<?= htmlspecialchars($username_val) ?>"
                            maxlength="50" autocomplete="username">
                        <?php if (isset($errors['username'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['username']) ?></div>
                        <?php endif; ?>
                    </div>
                    <small class="text-muted">Letters, numbers, and underscores only</small>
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
                            placeholder="Min. 6 characters" maxlength="100" autocomplete="new-password">
                        <button class="btn btn-outline-secondary border-start-0" type="button" id="togglePwd" tabindex="-1"
                            style="border-radius:0 0.75rem 0.75rem 0; border:1.5px solid #dee2e6;">
                            <i class="bi bi-eye" id="eyeIcon"></i>
                        </button>
                        <?php if (isset($errors['password'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['password']) ?></div>
                        <?php endif; ?>
                    </div>
                    <div class="mt-2">
                        <div class="progress" style="height:4px; border-radius:2px;">
                            <div class="progress-bar" id="strengthBar" role="progressbar" style="width:0%; transition:width 0.3s;"></div>
                        </div>
                        <small id="strengthText" class="text-muted" style="font-size:0.75rem;"></small>
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label for="confirm_password" class="form-label">
                        <i class="bi bi-shield-lock me-1 text-warning"></i>Confirm Password
                    </label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                        <input type="password" id="confirm_password" name="confirm_password"
                            class="form-control <?= isset($errors['confirm']) ? 'is-invalid' : '' ?>"
                            placeholder="Re-enter your password" maxlength="100" autocomplete="new-password">
                        <?php if (isset($errors['confirm'])): ?>
                            <div class="invalid-feedback"><?= htmlspecialchars($errors['confirm']) ?></div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="d-grid mb-3">
                    <button type="submit" class="btn btn-brand btn-lg">
                        <i class="bi bi-person-check me-2"></i>Create Account
                    </button>
                </div>

                <p class="text-center text-muted mb-0" style="font-size:0.9rem;">
                    Already have an account?
                    <a href="login.php" class="fw-semibold" style="color:var(--brand-accent-dark);">Login here</a>
                </p>
            </form>
        </div>
    </div>
</div>

<script>
const form          = document.getElementById('registerForm');
const usernameInput = document.getElementById('username');
const passwordInput = document.getElementById('password');
const confirmInput  = document.getElementById('confirm_password');
const toggleBtn     = document.getElementById('togglePwd');
const eyeIcon       = document.getElementById('eyeIcon');
const strengthBar   = document.getElementById('strengthBar');
const strengthText  = document.getElementById('strengthText');

toggleBtn.addEventListener('click', () => {
    const isPwd = passwordInput.type === 'password';
    passwordInput.type = isPwd ? 'text' : 'password';
    eyeIcon.className  = isPwd ? 'bi bi-eye-slash' : 'bi bi-eye';
});

passwordInput.addEventListener('input', () => {
    const val = passwordInput.value;
    let score = 0;
    if (val.length >= 6)           score++;
    if (val.length >= 10)          score++;
    if (/[A-Z]/.test(val))         score++;
    if (/[0-9]/.test(val))         score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;
    const colors = ['#ef4444','#f97316','#eab308','#22c55e','#16a34a'];
    const labels = ['Very Weak','Weak','Fair','Strong','Very Strong'];
    strengthBar.style.width = (score / 5 * 100) + '%';
    strengthBar.style.backgroundColor = colors[score - 1] || '#e5e7eb';
    strengthText.textContent = val.length ? '🔐 ' + (labels[score - 1] || '') : '';
    strengthText.style.color = colors[score - 1] || '#6b7280';
});

function showError(input, msg) {
    input.classList.add('is-invalid');
    input.classList.remove('is-valid');
    let fb = input.parentElement.querySelector('.invalid-feedback');
    if (!fb) { fb = document.createElement('div'); fb.className = 'invalid-feedback'; input.parentElement.appendChild(fb); }
    fb.textContent = msg;
}
function clearError(input) {
    input.classList.remove('is-invalid');
    input.classList.add('is-valid');
}

usernameInput.addEventListener('blur', () => {
    const v = usernameInput.value.trim();
    if (!v) showError(usernameInput, 'Username is required.');
    else if (v.length < 3) showError(usernameInput, 'At least 3 characters required.');
    else if (!/^[a-zA-Z0-9_]+$/.test(v)) showError(usernameInput, 'Only letters, numbers, and underscores.');
    else clearError(usernameInput);
});

passwordInput.addEventListener('blur', () => {
    if (!passwordInput.value) showError(passwordInput, 'Password is required.');
    else if (passwordInput.value.length < 6) showError(passwordInput, 'At least 6 characters required.');
    else clearError(passwordInput);
});

confirmInput.addEventListener('blur', () => {
    if (!confirmInput.value) showError(confirmInput, 'Please confirm your password.');
    else if (confirmInput.value !== passwordInput.value) showError(confirmInput, 'Passwords do not match.');
    else clearError(confirmInput);
});

form.addEventListener('submit', (e) => {
    let valid = true;
    const u = usernameInput.value.trim();
    if (!u) { showError(usernameInput, 'Username is required.'); valid = false; }
    else if (u.length < 3) { showError(usernameInput, 'At least 3 characters required.'); valid = false; }
    else if (!/^[a-zA-Z0-9_]+$/.test(u)) { showError(usernameInput, 'Only letters, numbers, underscores.'); valid = false; }
    if (!passwordInput.value) { showError(passwordInput, 'Password is required.'); valid = false; }
    else if (passwordInput.value.length < 6) { showError(passwordInput, 'Min. 6 characters.'); valid = false; }
    if (!confirmInput.value) { showError(confirmInput, 'Please confirm your password.'); valid = false; }
    else if (confirmInput.value !== passwordInput.value) { showError(confirmInput, 'Passwords do not match.'); valid = false; }
    if (!valid) e.preventDefault();
});
</script>

<?php include 'includes/footer.php'; ?>
