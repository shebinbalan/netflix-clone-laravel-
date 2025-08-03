@extends('layouts.frontend')

@section('title', 'Choose Plan')

@section('content')
<div class="container mt-5">
    <h2 class="text-center mb-4">Choose Your Subscription Plan</h2>

    <form id="subscription-form" method="POST">
        @csrf
        <div class="row justify-content-center">
            @foreach(['free', 'basic', 'premium'] as $plan)
                <div class="col-md-3">
                    <div class="card mb-3">
                        <div class="card-body text-center">
                            <h5 class="card-title text-capitalize">{{ $plan }}</h5>
                            <p class="card-text">
                                @switch($plan)
                                    @case('free') ₹0 / month @break
                                    @case('basic') ₹199 / month @break
                                    @case('premium') ₹499 / month @break
                                @endswitch
                            </p>
                            <input type="radio" class="plan-radio d-none" name="plan" value="{{ $plan }}" id="plan_{{ $plan }}" required>
                            <label for="plan_{{ $plan }}" class="btn btn-outline-primary w-100">Choose</label>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        {{-- Free plan submit button --}}
        <div id="free-submit" class="text-center mt-4 d-none">
            <button type="submit" class="btn btn-success">Subscribe to Free Plan</button>
        </div>

        {{-- Razorpay trigger --}}
        <div id="razorpay-button" class="text-center mt-4 d-none">
            <button type="button" class="btn btn-primary" id="pay-now">Pay & Subscribe</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    let selectedPlan = null;

    document.querySelectorAll('.plan-radio').forEach(radio => {
        radio.addEventListener('change', function () {
            selectedPlan = this.value;
            const freeSubmit = document.getElementById('free-submit');
            const razorpayButton = document.getElementById('razorpay-button');

            if (selectedPlan === 'free') {
                freeSubmit.classList.remove('d-none');
                razorpayButton.classList.add('d-none');
            } else {
                freeSubmit.classList.add('d-none');
                razorpayButton.classList.remove('d-none');
            }
        });
    });

    document.getElementById('pay-now').addEventListener('click', function () {
        if (!selectedPlan) return;

        // Basic: 19900 paise; Premium: 49900 paise
        const planAmount = selectedPlan === 'basic' ? 19900 : 49900;

        const options = {
            key: "{{ config('services.razorpay.key') }}",
            amount: planAmount,
            currency: "INR",
            name: "Your App Name",
            description: "Subscription Payment",
            handler: function (response) {
                // Send payment + plan info to server
                fetch("{{ route('razorpay.payment.verify') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        razorpay_payment_id: response.razorpay_payment_id,
                        plan: selectedPlan
                    })
                }).then(res => res.json())
                  .then(data => {
                      if (data.success) {
                          alert("Subscription successful!");
                          window.location.href = "{{ route('profile.show') }}";
                      } else {
                          alert("Payment failed. Please try again.");
                      }
                  });
            },
            prefill: {
                name: "{{ auth()->user()->name }}",
                email: "{{ auth()->user()->email }}"
            },
            theme: {
                color: "#3399cc"
            }
        };
        const rzp = new Razorpay(options);
        rzp.open();
    });
</script>
@endpush
