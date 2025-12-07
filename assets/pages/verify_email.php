<?php global $user; ?>
<div class="login">
    <div class="col-md-4 col-sm-11 bg-white border rounded p-4 shadow-sm" style="max-width: 400px;">
        <form method="post" action="assets/php/actions.php?verify_email">
            <!-- Header Section -->
            <div class="text-center mb-4">
                <i class="bi bi-shield-lock fs-1 text-primary"></i>
                <h1 class="h5 mb-3 fw-normal">Verify Your Email</h1>
                <p class="text-muted">We sent a code to <span class="fw-bold"><?=htmlspecialchars($user['email'])?></span></p>
            </div>

            <!-- Verification Code Input -->
            <div class="mb-4">
                <div class="form-floating">
                    <input type="text" 
                           name="code" 
                           class="form-control" 
                           id="floatingPassword" 
                           placeholder="######"
                           maxlength="6"
                           pattern="\d{6}"
                           inputmode="numeric"
                           required>
                    <label for="floatingPassword">6-digit code</label>
                </div>
                <small class="text-muted">Enter the 6-digit verification code</small>
            </div>

            <!-- Status Messages -->
            <?php if(isset($_GET['resended'])): ?>
                <div class="alert alert-success py-2">
                    <i class="bi bi-check-circle-fill me-2"></i> Verification code resent!
                </div>
            <?php endif; ?>
            
            <?=showError('email_verify')?>

            <!-- Action Buttons -->
            <div class="d-grid gap-2">
                <button class="btn btn-primary py-2" type="submit">
                    <i class="bi bi-envelope-check me-2"></i> Verify Email
                </button>
                
                <div class="d-flex justify-content-between mt-2">
                    <a href="assets/php/actions.php?resend_code" class="btn btn-sm btn-outline-secondary">
                        <i class="bi bi-arrow-repeat me-1"></i> Resend Code
                    </a>
                    <a href="assets/php/actions.php?logout" class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-arrow-left-circle me-1"></i> Logout
                    </a>
                </div>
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