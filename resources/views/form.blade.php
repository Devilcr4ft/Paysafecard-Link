@extends('layouts.app')

@section('title', trans('psclink::messages.payment.title'))

@push('styles')
<style>
    .psc-amount-btn { cursor: pointer; }
    .psc-amount-btn input[type="radio"]:checked + .card { border-color: #0d6efd; background: #e8f0fe; }
    #customAmountWrap { display: none; }
</style>
@endpush

@push('footer-scripts')
<script>
    document.querySelectorAll('.psc-preset').forEach(function (el) {
        el.addEventListener('change', function () {
            document.getElementById('customAmountWrap').style.display =
                this.value === 'custom' ? 'block' : 'none';
            if (this.value !== 'custom') {
                document.getElementById('cardAmountInput').value = this.value;
            } else {
                document.getElementById('cardAmountInput').value = '';
            }
        });
    });
    document.getElementById('customAmount').addEventListener('input', function () {
        document.getElementById('cardAmountInput').value = this.value;
    });
</script>
@endpush

@section('content')
    <div class="container content">
        <h1>{{ trans('psclink::messages.payment.title') }}</h1>

        <div class="card shadow-sm">
            <div class="card-body">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <p class="mb-3">
                    {{ trans('psclink::messages.payment.total') }}:
                    <strong>{{ number_format($amount, 2) }} {{ $currency }}</strong>
                </p>

                <form action="{{ route('psclink.submit') }}" method="POST">
                    @csrf

                    <input type="hidden" name="shop_payment_id" value="{{ $shopPaymentId }}">
                    <input type="hidden" name="card_amount" id="cardAmountInput">

                    {{-- PSC Code --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold" for="pscCodeInput">
                            {{ trans('psclink::messages.payment.code_label') }}
                        </label>
                        <input type="text"
                               class="form-control form-control-lg @error('psc_code') is-invalid @enderror"
                               id="pscCodeInput"
                               name="psc_code"
                               placeholder="0000 0000 0000 0000"
                               maxlength="19"
                               autocomplete="off"
                               value="{{ old('psc_code') }}"
                               required>
                        @error('psc_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">{{ trans('psclink::messages.payment.code_hint') }}</div>
                    </div>

                    {{-- Amount selection --}}
                    <div class="mb-4">
                        <label class="form-label fw-semibold">{{ trans('psclink::messages.payment.amount_label') }}</label>
                        <div class="row g-2">
                            @foreach([5, 10, 25, 50] as $preset)
                                <div class="col-6 col-md-3">
                                    <label class="psc-amount-btn w-100">
                                        <input type="radio" name="psc_preset" value="{{ $preset }}" class="visually-hidden psc-preset">
                                        <div class="card text-center py-3">
                                            <strong>{{ $preset }} €</strong>
                                        </div>
                                    </label>
                                </div>
                            @endforeach
                            <div class="col-6 col-md-3">
                                <label class="psc-amount-btn w-100">
                                    <input type="radio" name="psc_preset" value="custom" class="visually-hidden psc-preset">
                                    <div class="card text-center py-3">
                                        <strong>{{ trans('psclink::messages.payment.custom') }}</strong>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="mt-3" id="customAmountWrap">
                            <input type="number" id="customAmount" class="form-control" min="0.01" step="0.01"
                                   placeholder="{{ trans('psclink::messages.payment.custom_placeholder') }}">
                        </div>

                        @error('card_amount')
                            <div class="text-danger mt-1 small">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-success btn-lg w-100">
                        <i class="bi bi-send"></i> {{ trans('psclink::messages.payment.submit') }}
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
