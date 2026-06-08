<x-app.header title="TnG Payment" />

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-warning text-dark">
                    <h5 class="mb-0">Touch 'n Go QR Payment</h5>
                </div>
                <div class="card-body text-center">
                    <div class="alert alert-info">
                        <strong>Amount to Pay:</strong> RM {{ number_format($amount, 2) }}<br>
                        <strong>Month:</strong> {{ $month }}
                    </div>
                    
                    <div class="mb-4">
                        <h6>Scan this QR code with your Touch 'n Go app:</h6>
                        <div class="qr-container p-3">
                            {!! $qrCode !!}
                        </div>
                        <p class="text-muted mt-2 small">
                            Open Touch 'n Go app → Tap 'Pay' → Scan QR Code
                        </p>
                    </div>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-clock me-2"></i>
                        This QR code expires in 15 minutes
                    </div>
                    
                    <div class="payment-status mt-3" id="paymentStatus">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Waiting for payment...</span>
                        </div>
                        <p class="mt-2">Waiting for payment confirmation...</p>
                    </div>
                    
                    <div class="mt-3">
                        <a href="{{ route('resident.rent.index') }}" class="btn btn-secondary">
                            Cancel Payment
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Poll for payment status every 3 seconds
    let paymentId = '{{ $paymentId }}';
    let checkCount = 0;
    let maxChecks = 300; // 15 minutes maximum (300 * 3 seconds)
    
    function checkPaymentStatus() {
        if (checkCount >= maxChecks) {
            document.getElementById('paymentStatus').innerHTML = `
                <div class="alert alert-danger">
                    <i class="fas fa-times-circle"></i>
                    Payment timeout. Please try again.
                </div>
                <a href="{{ route('resident.rent.index') }}" class="btn btn-primary">Go Back</a>
            `;
            return;
        }
        
        checkCount++;
        
        fetch('{{ route("resident.rent.tng.status", "") }}/' + paymentId)
            .then(response => response.json())
            .then(data => {
                if (data.status === 'paid') {
                    document.getElementById('paymentStatus').innerHTML = `
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            Payment successful! Redirecting...
                        </div>
                    `;
                    setTimeout(() => {
                        window.location.href = '{{ route("resident.rent.index") }}';
                    }, 2000);
                } else if (data.status === 'failed') {
                    document.getElementById('paymentStatus').innerHTML = `
                        <div class="alert alert-danger">
                            <i class="fas fa-times-circle"></i>
                            Payment failed. Please try again.
                        </div>
                        <a href="{{ route('resident.rent.index') }}" class="btn btn-primary">Try Again</a>
                    `;
                } else {
                    setTimeout(checkPaymentStatus, 3000);
                }
            })
            .catch(error => {
                console.error('Error:', error);
                setTimeout(checkPaymentStatus, 3000);
            });
    }
    
    // Start checking payment status after 5 seconds
    setTimeout(checkPaymentStatus, 5000);
</script>

<style>
    .qr-container {
        background: white;
        padding: 20px;
        border-radius: 10px;
        display: inline-block;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .qr-container svg {
        width: 250px;
        height: 250px;
    }
</style>


<x-app.footer />