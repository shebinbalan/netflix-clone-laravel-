@extends('layouts.frontend')

@section('title', 'Checkout')

@section('content')
<div class="container mt-5">
    <h2 class="text-center">Subscribe to {{ ucfirst($plan) }} Plan</h2>
    <p class="text-center">Amount: ₹{{ $amount / 100 }}</p>

    <div class="text-center mt-4">
        <button id="rzp-button" class="btn btn-primary">Pay with Razorpay</button>
    </div>

    <form id="payment-form" action="{{ route('razorpay.verify') }}" method="POST" style="display:none;">
        @csrf
        <input type="hidden" name="razorpay_payment_id" id="razorpay_payment_id">
        <input type="hidden" name="razorpay_order_id" id="razorpay_order_id">
        <input type="hidden" name="razorpay_signature" id="razorpay_signature">
        <input type="hidden" name="plan" value="{{ $plan }}">
        <input type="hidden" name="amount" value="{{ $amount }}">
    </form>
</div>
@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
    const options = {
        "key": "{{ config('services.razorpay.key') }}",
        "amount": "{{ $amount }}", // in paise
        "currency": "INR",
        "name": "YourApp",
        "description": "{{ ucfirst($plan) }} Plan Subscription",
        "handler": function (response){
            document.getElementById('razorpay_payment_id').value = response.razorpay_payment_id;
            document.getElementById('razorpay_order_id').value = response.razorpay_order_id;
            document.getElementById('razorpay_signature').value = response.razorpay_signature;
            document.getElementById('payment-form').submit();
        },
        "prefill": {
            "name": "{{ auth()->user()->name }}",
            "email": "{{ auth()->user()->email }}"
        },
        "theme": {
            "color": "#528FF0"
        }
    };

    const rzp1 = new Razorpay(options);
    document.getElementById('rzp-button').onclick = function(e){
        rzp1.open();
        e.preventDefault();
    };
</script>
@endpush
