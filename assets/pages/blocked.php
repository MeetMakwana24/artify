<?php
global $user;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Blocked - <?=htmlspecialchars($user['first_name'].' '.$user['last_name'])?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .blocked-container {
            max-width: 500px;
            margin: 5rem auto;
            animation: fadeIn 0.5s ease-in-out;
        }
        .blocked-card {
            border: none;
            border-left: 5px solid #dc3545;
            border-radius: 8px;
        }
        .blocked-icon {
            font-size: 3rem;
            color: #dc3545;
            margin-bottom: 1rem;
        }
        .contact-info {
            background-color: #f8d7da;
            border-radius: 5px;
            padding: 10px;
            margin-top: 20px;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <div class="container blocked-container">
        <div class="card blocked-card p-4 shadow-sm">
            <div class="text-center">
                <div class="blocked-icon">
                    <i class="fas fa-ban"></i>
                </div>
                <h2 class="h4 mb-3">Account Restricted</h2>
            </div>
            
            <div class="alert alert-danger" role="alert">
                <p class="mb-1">Hello, <strong><?=htmlspecialchars($user['first_name'].' '.$user['last_name'])?></strong>!</p>
                <p class="mb-0">Your account <strong>(<?=htmlspecialchars($user['email'])?>)</strong> has been temporarily suspended by the administration.</p>
            </div>
            
            <div class="contact-info">
                <h5 class="h6 mb-2"><i class="fas fa-info-circle me-2"></i>Need Help?</h5>
                <ul class="list-unstyled small">
                    <li><i class="fas fa-phone-alt me-2"></i> Support: +91 9974846100</li>
                    <li><i class="fas fa-envelope me-2"></i> Email: artifysupport@gmail.com</li>
                    <li><i class="fas fa-clock me-2"></i> Hours: Mon-Fri, 9AM-5PM EST</li>
                </ul>
            </div>
            
            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                <a href="assets/php/actions.php?logout" class="btn btn-outline-danger me-md-2">
                    <i class="fas fa-sign-out-alt me-1"></i> Logout
                </a>
                <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#appealModal">
                    <i class="fas fa-paper-plane me-1"></i> Appeal
                </button>
            </div>
        </div>
    </div>
    
    <!-- Appeal Modal -->
    <div class="modal fade" id="appealModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Submit Appeal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="appealForm">
                        <div class="mb-3">
                            <label for="appealMessage" class="form-label">Please explain why you believe your account should be reinstated:</label>
                            <textarea class="form-control" id="appealMessage" rows="4" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="contactPhone" class="form-label">Best phone number to reach you:</label>
                            <input type="tel" class="form-control" id="contactPhone">
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary" id="submitAppealBtn">Submit Appeal</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Success Modal -->
    <div class="modal fade" id="successModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title"><i class="fas fa-check-circle me-2"></i>Appeal Submitted</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center py-4">
                    <div class="mb-3">
                        <i class="fas fa-check-circle text-success" style="font-size: 3rem;"></i>
                    </div>
                    <h4>Thank You!</h4>
                    <p>Your appeal has been successfully submitted. We will review your request and contact you soon.</p>
                </div>
                <div class="modal-footer justify-content-center">
                    <button type="button" class="btn btn-success" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const submitAppealBtn = document.getElementById('submitAppealBtn');
            const appealForm = document.getElementById('appealForm');
            const appealModalEl = document.getElementById('appealModal');
            const appealModal = new bootstrap.Modal(appealModalEl);
            
            submitAppealBtn.addEventListener('click', function() {
                if (appealForm.checkValidity()) {
                    // Here you would typically send the appeal to your backend
                    // For demo purposes, we'll just show the success modal
                    
                    // Hide the appeal modal
                    appealModal.hide();
                    
                    // Show success modal
                    const successModal = new bootstrap.Modal(document.getElementById('successModal'));
                    successModal.show();
                    
                    // Reset form for next use
                    appealForm.reset();
                } else {
                    // Trigger HTML5 validation
                    appealForm.reportValidity();
                }
            });
        });
    </script>
</body>
</html>