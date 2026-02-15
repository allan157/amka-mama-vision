@extends('frontend.layouts.app')

@section('meta_title', 'Registration Successful | Amka Mama Vision')
@section('meta_description', 'Thank you for registering with Amka Mama Vision. Your membership application has been received.')

@section('content')
<div class="container py-5 mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="text-center mb-5" data-aos="fade-up">
                <div class="display-1 text-success mb-3">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h1 class="display-5 fw-bold gradient-text">Registration Successful!</h1>
                <p class="lead text-muted">Thank you for joining Amka Mama Vision</p>
            </div>

            <div class="card border-0 shadow-lg" data-aos="fade-up">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h4 class="fw-bold">Your Membership Number</h4>
                        <div class="display-6 fw-bold text-primary mt-3">{{ $member->membership_number }}</div>
                        <p class="text-muted mt-2">Please save this number for future reference</p>
                    </div>

                    <div class="mpesa-instructions mt-4">
                        <h5 class="mb-3"><i class="fas fa-info-circle me-2 text-primary"></i>Next Steps</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                        <span class="fw-bold text-primary">1</span>
                                    </div>
                                    <div>
                                        <strong>Payment Verification</strong>
                                        <p class="small text-muted mb-0">Your payment of KES {{ number_format($payment->amount) }} is being verified</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                        <span class="fw-bold text-primary">2</span>
                                    </div>
                                    <div>
                                        <strong>Admin Approval</strong>
                                        <p class="small text-muted mb-0">Our team will review and approve your application</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                        <span class="fw-bold text-primary">3</span>
                                    </div>
                                    <div>
                                        <strong>SMS Confirmation</strong>
                                        <p class="small text-muted mb-0">You'll receive an SMS once approved</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="d-flex">
                                    <div class="bg-primary bg-opacity-10 rounded-circle p-2 me-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                        <span class="fw-bold text-primary">4</span>
                                    </div>
                                    <div>
                                        <strong>Programme Orientation</strong>
                                        <p class="small text-muted mb-0">You'll be invited for orientation session</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info mt-4">
                        <i class="fas fa-clock me-2"></i>
                        Verification typically takes 1-2 business days. You'll receive an SMS notification once your membership is approved.
                    </div>

                    <div class="text-center mt-4">
                        <h5 class="mb-3">Transaction Details</h5>
                        <table class="table table-bordered">
                            <tr>
                                <th>Transaction Code</th>
                                <td>{{ $payment->transaction_id }}</td>
                            </tr>
                            <tr>
                                <th>Amount Paid</th>
                                <td>KES {{ number_format($payment->amount) }}</td>
                            </tr>
                            <tr>
                                <th>Payment Date</th>
                                <td>{{ $payment->payment_date->format('d M Y, H:i') }}</td>
                            </tr>
                            <tr>
                                <th>Status</th>
                                <td><span class="badge bg-warning">Pending Verification</span></td>
                            </tr>
                        </table>
                    </div>

                    <div class="d-grid gap-3 mt-4">
                        <a href="{{ route('home') }}" class="btn btn-gradient">
                            <i class="fas fa-home me-2"></i>Return to Home
                        </a>
                        <button onclick="window.print()" class="btn btn-outline-secondary">
                            <i class="fas fa-print me-2"></i>Print Details
                        </button>
                    </div>
                </div>
            </div>

            <!-- Social Share -->
            <div class="text-center mt-4">
                <p class="text-muted mb-3">Share your achievement</p>
                <div class="social-links">
                    <a href="#" class="bg-primary"><i class="fab fa-facebook-f"></i></a>
                    <a href="#" class="bg-info"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="bg-success"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .navbar, footer, .social-links, .btn {
        display: none !important;
    }
    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
    }
}
</style>
@endsection