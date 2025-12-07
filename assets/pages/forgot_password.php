<div class="login">
    <div class="col-lg-4 col-md-8 col-sm-12 bg-white border rounded p-4 shadow-sm" style="max-width: 450px;">
        <?php
        if(isset($_SESSION['forgot_code']) && !isset($_SESSION['auth_temp'])){
            $action = 'verifycode';
        } elseif(isset($_SESSION['forgot_code']) && isset($_SESSION['auth_temp'])){
            $action = 'changepassword';
        } else {
            $action = 'forgotpassword';
        }
        ?>
        
        <form method="post" action="assets/php/actions.php?<?=$action?>">
            <div class="text-center mb-4">
                <i class="bi bi-shield-lock fs-1 text-primary mb-3"></i>
                <h1 class="h4 mb-2 fw-normal">
                    <?= $action == 'forgotpassword' ? 'Reset Your Password' : 
                       ($action == 'verifycode' ? 'Verify Your Code' : 'Create New Password') ?>
                </h1>
                <p class="text-muted small">
                    <?= $action == 'forgotpassword' ? 'We\'ll send a verification code to your email' : 
                       ($action == 'verifycode' ? 'Enter the 6-digit code sent to your email' : 'Choose a strong new password') ?>
                </p>
            </div>

            <?php if($action == 'forgotpassword'): ?>
                <div class="mb-4">
                    <div class="form-floating">
                        <input type="email" 
                               name="email" 
                               class="form-control" 
                               id="forgotEmail" 
                               placeholder="Enter your email"
                               required>
                        <label for="forgotEmail">Email address</label>
                    </div>
                    <?= showError('email') ?>
                </div>
                
                <button class="btn btn-primary w-100 py-2 mb-3" type="submit">
                    <i class="bi bi-send-fill me-2"></i> Send Verification Code
                </button>

            <?php elseif($action == 'verifycode'): ?>
                <div class="alert alert-info py-2 small">
                    <i class="bi bi-info-circle me-2"></i> Code sent to: <?=htmlspecialchars($_SESSION['forgot_email'])?>
                </div>
                
                <div class="mb-4">
                    <div class="form-floating">
                        <input type="text" 
                               name="code" 
                               class="form-control" 
                               id="verificationCode" 
                               placeholder="######"
                               maxlength="6"
                               pattern="\d{6}"
                               inputmode="numeric"
                               required>
                        <label for="verificationCode">6-digit code</label>
                    </div>
                    <?= showError('email_verify') ?>
                </div>
                
                <button class="btn btn-primary w-100 py-2 mb-3" type="submit">
                    <i class="bi bi-check-circle-fill me-2"></i> Verify Code
                </button>

            <?php elseif($action == 'changepassword'): ?>
                <div class="alert alert-success py-2 small">
                    <i class="bi bi-check-circle me-2"></i> Verified: <?=htmlspecialchars($_SESSION['forgot_email'])?>
                </div>
                
                <div class="mb-4">
                        <div class="form-floating position-relative">
                            <input type="password" 
                                name="password" 
                                class="form-control" 
                                id="newPassword" 
                                placeholder="New password"
                                required>
                            <label for="newPassword">New password</label>

                            <!-- Eye Button -->
                            <button type="button" 
                                    class="position-absolute top-50 end-0 translate-middle-y me-2 p-0 bg-transparent border-0"
                                    style="z-index: 10;" 
                                    onclick="togglePasswordVisibility()">
                                <i class="bi bi-eye fs-5" id="eyeIcon"></i>
                            </button>

                        </div>

                    <div class="form-text small">Use 8+ characters with mix of letters, numbers & symbols</div>
                    <?= showError('password') ?>
                </div>
                
                <button class="btn btn-primary w-100 py-2 mb-3" type="submit">
                    <i class="bi bi-key-fill me-2"></i> Change Password
                </button>
            <?php endif; ?>

            <div class="text-center mt-3">
                <a href="?login" class="btn btn-outline-secondary btn-sm">
                    <i class="bi bi-arrow-left-circle me-1"></i> Back to Login
                </a>
            </div>
        </form>
    </div>
</div>

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

<!-- Bootstrap JS Bundle (includes Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
function togglePasswordVisibility() {
    const passwordInput = document.getElementById("newPassword");
    const eyeIcon = document.getElementById("eyeIcon");

    if (passwordInput.type === "password") {
        passwordInput.type = "text";
        eyeIcon.classList.remove("bi-eye");
        eyeIcon.classList.add("bi-eye-slash");
    } else {
        passwordInput.type = "password";
        eyeIcon.classList.remove("bi-eye-slash");
        eyeIcon.classList.add("bi-eye");
    }
}
</script>
