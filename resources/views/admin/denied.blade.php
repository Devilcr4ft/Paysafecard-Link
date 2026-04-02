@extends('admin.layouts.admin')

@section('title', trans('psclink::admin.nav.denied'))

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 fw-bold text-primary">{{ trans('psclink::admin.nav.denied') }}</h6>
        </div>
        <div class="card-body">
            @if($payments->isEmpty())
                <p class="text-muted mb-0">{{ trans('psclink::admin.payments.empty') }}</p>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>{{ trans('messages.fields.user') }}</th>
                            <th>{{ trans('psclink::admin.nav.product') }}</th>
                            <th>{{ trans('psclink::admin.fields.card_amount') }}</th>
                            <th>{{ trans('psclink::admin.fields.required_amount') }}</th>
                            <th>{{ trans('psclink::admin.fields.admin_note') }}</th>
                            <th>{{ trans('psclink::admin.fields.reviewed_by') }}</th>
                            <th>{{ trans('psclink::admin.fields.reviewed_at') }}</th>
                            <th>{{ trans('messages.fields.date') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($payments as $payment)
                            <tr>
                                <td>{{ $payment->id }}</td>
                                <td>
                                    <a href="{{ route('admin.users.edit', $payment->user) }}" class="text-decoration-none">
                                        {{ $payment->user->name }}
                                    </a>
                                </td>
                                <td>
                                    @if($payment->shopPayment && $payment->shopPayment->items->isNotEmpty())
                                        @foreach($payment->shopPayment->items as $item)
                                            <span class="d-block">{{ $item->name }}@if($item->quantity > 1) &times;{{ $item->quantity }}@endif</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>
                                <td>{{ number_format($payment->card_amount, 2) }} {{ $payment->currency }}</td>
                                <td>{{ number_format($payment->required_amount, 2) }} {{ $payment->currency }}</td>
                                <td>{{ $payment->admin_note ?? '—' }}</td>
                                <td>{{ $payment->reviewer?->name ?? '—' }}</td>
                                <td>{{ $payment->reviewed_at ? format_date($payment->reviewed_at, true) : '—' }}</td>
                                <td>{{ format_date($payment->created_at, true) }}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
