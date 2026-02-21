<?php include_once 'header.php'; ?>
<?php
$page_data = db_query("select * from tbl_site_pages where site_pages_id='80'");
$page = mysqli_fetch_array($page_data);
?>
<!-- Enhanced Breadcrumb -->
<div class="container-fluid py-3" style="background: linear-gradient(135deg, #2151a0 0%, #1a2c4b 100%);">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item">
                            <a href="<?= $site_url ?>" class="text-decoration-none text-golden">
                                <i class="fas fa-home me-1"></i>Home
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="<?= $site_url ?>/buy-leads.html" class="text-decoration-none text-golden">
                                Buy Leads
                            </a>
                        </li>
                        <li class="breadcrumb-item active text-white" aria-current="page">
                            <i class="fas fa-credit-card me-1"></i>Payment
                        </li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>

<!-- Main Payment Section -->
<section class="py-5" style="background-color: #f8f9fa;">
    <div class="container">
        <!-- Header Section -->
        <div class="row justify-content-center mb-5">
            <div class="col-lg-8 col-md-10 text-center">
                <div class="position-relative mb-4">
                    <div class="bg-golden-opacity-10 d-inline-block p-3 rounded-circle">
                        <i class="fas fa-lock fa-3x text-golden"></i>
                    </div>
                    <div class="position-absolute top-0 start-50 translate-middle mt-4">
                        <div class="bg-navy p-1 rounded-circle">
                            <i class="fas fa-shield-alt fa-xs text-white"></i>
                        </div>
                    </div>
                </div>
                <h1 class="fw-bold mb-3" style="color: #2151a0;">Complete Your Payment</h1>
                <p class="lead text-muted mb-3">Choose your preferred payment method to activate your premium membership
                </p>
                <div class="mx-auto"
                    style="width: 80px; height: 3px; background: linear-gradient(90deg, #2151a0, #d4af37, #2151a0);">
                </div>
            </div>
        </div>

        <!-- Payment Cards -->
        <div class="row g-4 justify-content-center">
            <!-- Razorpay Card -->
            <div class="col-xl-5 col-lg-6">
                <div class="card payment-card border-0 h-100">
                    <div class="card-header position-relative border-0 pt-4 pb-3"
                        style="background: linear-gradient(135deg, #2151a0 0%, #1a2c4b 100%);">
                        <div class="position-absolute top-0 start-50 translate-middle mt-n3">
                            <span class="badge bg-golden px-3 py-2 fw-bold rounded-pill">
                                <i class="fas fa-bolt me-1"></i>Recommended
                            </span>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-10 p-3 rounded-circle me-3">
                                <i class="fas fa-credit-card fa-2x text-white"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0 text-white">Secure Online Payment</h4>
                                <p class="text-golden mb-0">Via Razorpay Gateway</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body pt-4">
                        <!-- Features -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3" style="color: #2151a0;">
                                <i class="fas fa-star text-golden me-2"></i>Key Benefits
                            </h6>
                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="d-flex align-items-center p-2 rounded"
                                        style="background-color: #f8f9fa;">
                                        <i class="fas fa-check-circle text-success me-2"></i>
                                        <span class="small">Instant Activation</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center p-2 rounded"
                                        style="background-color: #f8f9fa;">
                                        <i class="fas fa-shield-alt text-success me-2"></i>
                                        <span class="small">SSL Secured</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center p-2 rounded"
                                        style="background-color: #f8f9fa;">
                                        <i class="fas fa-mobile-alt text-success me-2"></i>
                                        <span class="small">UPI/Net Banking</span>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="d-flex align-items-center p-2 rounded"
                                        style="background-color: #f8f9fa;">
                                        <i class="fas fa-headset text-success me-2"></i>
                                        <span class="small">24/7 Support</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Pricing Info -->
                        <div class="p-4 rounded mb-4"
                            style="background: linear-gradient(135deg, #2151a0 0%, #1a2c4b 100%);">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-white-50">Membership Fee</span>
                                <span class="h4 fw-bold text-white">₹9,999</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="text-white-50">Processing Fee</span>
                                <span class="text-success fw-bold">₹0 (Free)</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="text-white-50">Total Amount</span>
                                <span class="h4 fw-bold text-golden">₹9,999</span>
                            </div>
                        </div>

                        <!-- Payment Button -->
                        <div class="text-center">
                            <a href="<?= $site_url ?>/razorpay-checkout.php"
                                class="btn btn-payment btn-lg w-100 py-3 fw-bold">
                                <i class="fas fa-lock me-2"></i>Proceed to Secure Payment
                            </a>
                            <p class="text-muted small mt-2">
                                <i class="fas fa-shield-alt me-1"></i>256-bit SSL Encryption | PCI DSS Compliant
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bank Transfer Card -->
            <div class="col-xl-5 col-lg-6">
                <div class="card payment-card border-0 h-100">
                    <div class="card-header border-0 pt-4 pb-3"
                        style="background: linear-gradient(135deg, #2c3e50 0%, #4a6278 100%);">
                        <div class="d-flex align-items-center">
                            <div class="bg-white bg-opacity-10 p-3 rounded-circle me-3">
                                <i class="fas fa-university fa-2x text-white"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0 text-white">Bank Transfer</h4>
                                <p class="text-golden mb-0">Direct Account Payment</p>
                            </div>
                        </div>
                    </div>

                    <div class="card-body pt-4">
                        <!-- Bank Details -->
                        <div class="mb-4">
                            <h6 class="fw-bold mb-3" style="color: #2151a0;">
                                <i class="fas fa-building text-golden me-2"></i>Bank Account Details
                            </h6>
                            <div class="p-4 rounded" style="background-color: #f8f9fa; border-left: 4px solid #d4af37;">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small mb-1">Account Name</label>
                                        <p class="fw-bold mb-0">Go 2 Export Mart Pvt. Ltd.</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small mb-1">Account Number</label>
                                        <p class="fw-bold mb-0">XXXX XXXX XXXX 1234</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small mb-1">IFSC Code</label>
                                        <p class="fw-bold mb-0">SBIN000XXXX</p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small mb-1">Bank & Branch</label>
                                        <p class="fw-bold mb-0">State Bank of India, Mumbai</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Instructions -->
                        <div class="alert alert-golden border-0 mb-4">
                            <div class="d-flex">
                                <i class="fas fa-info-circle fa-lg me-3 mt-1 text-golden"></i>
                                <div>
                                    <h6 class="fw-bold mb-1" style="color: #2151a0;">Important Instructions</h6>
                                    <p class="mb-0 small">
                                        1. Use your registered email as payment reference<br>
                                        2. Email receipt to <strong>accounts@go2exportmart.com</strong><br>
                                        3. Activation within 2-4 hours of verification
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-grid gap-3">
                            <a href="mailto:accounts@go2exportmart.com?subject=Bank%20Transfer%20Receipt&body=Please%20find%20attached%20payment%20receipt."
                                class="btn btn-outline-golden btn-lg py-3 fw-bold">
                                <i class="fas fa-paper-plane me-2"></i>Email Payment Receipt
                            </a>
                            <button onclick="copyBankDetails()" class="btn btn-outline-navy btn-lg py-3 fw-bold">
                                <i class="fas fa-copy me-2"></i>Copy Bank Details
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Support Section -->
        <div class="row justify-content-center mt-5">
            <div class="col-lg-10">
                <div class="card border-0 shadow-lg"
                    style="background: linear-gradient(135deg, #2151a0 0%, #1a2c4b 100%);">
                    <div class="card-body p-4">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h5 class="fw-bold text-white mb-2">
                                    <i class="fas fa-headset me-2 text-golden"></i>Need Payment Assistance?
                                </h5>
                                <p class="mb-0 text-white-50">Our dedicated support team is available to help you with
                                    any payment-related queries or technical issues.</p>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="d-grid gap-2">
                                    <a href="tel:+911234567890" class="btn btn-golden">
                                        <i class="fas fa-phone-alt me-2"></i>Call +91 12345 67890
                                    </a>
                                    <a href="mailto:support@go2exportmart.com" class="btn btn-outline-golden">
                                        <i class="fas fa-envelope me-2"></i>Email Support
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Security Badges -->
        <div class="row justify-content-center mt-5">
            <div class="col-lg-12">
                <div class="text-center">
                    <h6 class="fw-bold text-muted mb-4 text-uppercase">
                        <i class="fas fa-shield-alt me-2 text-golden"></i>100% Secure & Trusted Payment
                    </h6>
                    <div class="d-flex justify-content-center flex-wrap gap-4">
                        <div class="text-center">
                            <div class="p-3 rounded-circle d-inline-block mb-2"
                                style="background: linear-gradient(135deg, #2151a0 0%, #1a2c4b 100%);">
                                <i class="fas fa-lock fa-2x text-golden"></i>
                            </div>
                            <p class="small mb-0 fw-bold">PCI DSS<br>Compliant</p>
                        </div>
                        <div class="text-center">
                            <div class="p-3 rounded-circle d-inline-block mb-2"
                                style="background: linear-gradient(135deg, #2151a0 0%, #1a2c4b 100%);">
                                <i class="fas fa-user-shield fa-2x text-golden"></i>
                            </div>
                            <p class="small mb-0 fw-bold">Data<br>Encryption</p>
                        </div>
                        <div class="text-center">
                            <div class="p-3 rounded-circle d-inline-block mb-2"
                                style="background: linear-gradient(135deg, #2151a0 0%, #1a2c4b 100%);">
                                <i class="fas fa-check-double fa-2x text-golden"></i>
                            </div>
                            <p class="small mb-0 fw-bold">Verified<br>Security</p>
                        </div>
                        <div class="text-center">
                            <div class="p-3 rounded-circle d-inline-block mb-2"
                                style="background: linear-gradient(135deg, #2151a0 0%, #1a2c4b 100%);">
                                <i class="fas fa-hourglass-half fa-2x text-golden"></i>
                            </div>
                            <p class="small mb-0 fw-bold">Instant<br>Activation</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Add CSS for custom colors -->
<style>
    :root {
        --navy-blue: #2151a0;
        --navy-light: #1a2c4b;
        --golden: #d4af37;
        --golden-light: #f4e4b8;
    }

    .bg-navy {
        background-color: var(--navy-blue) !important;
    }

    .bg-golden {
        background-color: var(--golden) !important;
    }

    .text-golden {
        color: var(--golden) !important;
    }

    .text-navy {
        color: var(--navy-blue) !important;
    }

    .bg-golden-opacity-10 {
        background-color: rgba(212, 175, 55, 0.1) !important;
    }

    .btn-payment {
        background: linear-gradient(135deg, var(--golden) 0%, #b8941f 100%);
        color: white;
        border: none;
        transition: all 0.3s ease;
    }

    .btn-payment:hover {
        background: linear-gradient(135deg, #b8941f 0%, var(--golden) 100%);
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
    }

    .btn-golden {
        background-color: var(--golden);
        color: var(--navy-blue);
        border: none;
        font-weight: 600;
    }

    .btn-golden:hover {
        background-color: #b8941f;
        color: white;
    }

    .btn-outline-golden {
        border: 2px solid var(--golden);
        color: var(--golden);
        background: transparent;
    }

    .btn-outline-golden:hover {
        background-color: var(--golden);
        color: var(--navy-blue);
    }

    .btn-outline-navy {
        border: 2px solid var(--navy-blue);
        color: var(--navy-blue);
        background: transparent;
    }

    .btn-outline-navy:hover {
        background-color: var(--navy-blue);
        color: white;
    }

    .payment-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border-radius: 15px;
        overflow: hidden;
    }

    .payment-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 15px 30px rgba(10, 25, 49, 0.15) !important;
    }

    .alert-golden {
        background-color: rgba(212, 175, 55, 0.1);
        border-left: 4px solid var(--golden);
    }
</style>

<!-- Enhanced JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Add hover animations
        const cards = document.querySelectorAll('.payment-card');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function () {
                this.style.transform = 'translateY(-10px)';
            });

            card.addEventListener('mouseleave', function () {
                this.style.transform = 'translateY(0)';
            });
        });

        // Track payment method selection
        const paymentButtons = document.querySelectorAll('a[href*="razorpay"], .btn-outline-golden');
        paymentButtons.forEach(button => {
            button.addEventListener('click', function (e) {
                const method = this.closest('.card').querySelector('h4').textContent;
                console.log(`Payment method selected: ${method}`);
                // Add analytics tracking here
            });
        });
    });

    function copyBankDetails() {
        const bankDetails = `Account Name: Go 2 Export Mart Pvt. Ltd.
Account Number: XXXX XXXX XXXX 1234
IFSC Code: SBIN000XXXX
Bank: State Bank of India, Mumbai Branch`;

        navigator.clipboard.writeText(bankDetails).then(() => {
            // Show success message
            const button = event.target.closest('button');
            const originalHTML = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check me-2"></i>Copied!';
            button.classList.remove('btn-outline-navy');
            button.classList.add('btn-success');

            setTimeout(() => {
                button.innerHTML = originalHTML;
                button.classList.remove('btn-success');
                button.classList.add('btn-outline-navy');
            }, 2000);
        }).catch(err => {
            alert('Failed to copy bank details. Please copy manually.');
        });
    }
</script>

<?php include_once 'footer.php'; ?>