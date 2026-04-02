@extends('admin.layouts.admin')

@section('title', trans('psclink::admin.nav.pending'))

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header d-flex align-items-center justify-content-between">
            <h6 class="m-0 fw-bold text-primary">
                {{ trans('psclink::admin.nav.pending') }}
                @if($payments->count() > 0)
                    <span class="badge bg-warning text-dark ms-1">{{ $payments->count() }}</span>
                @endif
            </h6>
        </div>
        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            @if($payments->isEmpty())
                <div class="alert alert-info mb-0">
                    <i class="bi bi-inbox"></i> {{ trans('psclink::admin.payments.empty') }}
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-dark">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">{{ trans('messages.fields.user') }}</th>
                            <th scope="col">{{ trans('psclink::admin.fields.psc_code') }}</th>
                            <th scope="col">{{ trans('psclink::admin.fields.card_amount') }}</th>
                            <th scope="col">{{ trans('psclink::admin.nav.product') }}</th>
                            <th scope="col">{{ trans('messages.fields.date') }}</th>
                            <th scope="col">{{ trans('messages.fields.action') }}</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($payments as $payment)
                            <tr>
                                <td class="text-muted small">{{ $payment->id }}</td>

                                {{-- Benutzer --}}
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <img src="{{ $payment->user->getAvatar() }}" class="rounded-circle"
                                             width="28" height="28" alt="">
                                        <a href="{{ route('admin.users.edit', $payment->user) }}" class="text-decoration-none">
                                            {{ $payment->user->name }}
                                        </a>
                                    </div>
                                </td>

                                {{-- Paysafecard Code (vollständig für Admin) --}}
                                <td>
                                    <code class="fs-6">
                                        {{ substr($payment->psc_code, 0, 4) }}-{{ substr($payment->psc_code, 4, 4) }}-{{ substr($payment->psc_code, 8, 4) }}-{{ substr($payment->psc_code, 12, 4) }}
                                    </code>
                                </td>

                                {{-- Betrag: Karte / Bestellung --}}
                                <td>
                                    <span class="badge bg-secondary">{{ number_format($payment->card_amount, 2) }} {{ $payment->currency }}</span>
                                    <span class="text-muted small ms-1">/ {{ number_format($payment->required_amount, 2) }} {{ $payment->currency }}</span>
                                </td>

                                {{-- Produkt --}}
                                <td>
                                    @if($payment->shopPayment && $payment->shopPayment->items->isNotEmpty())
                                        @foreach($payment->shopPayment->items as $item)
                                            <span class="d-block">{{ $item->name }}@if($item->quantity > 1) &times;{{ $item->quantity }}@endif</span>
                                        @endforeach
                                    @else
                                        <span class="text-muted">—</span>
                                    @endif
                                </td>

                                {{-- Datum --}}
                                <td class="text-nowrap">{{ format_date($payment->created_at, true) }}</td>

                                {{-- Aktionen --}}
                                <td class="text-nowrap">
                                    {{-- Accept --}}
                                    <form action="{{ route('psclink.admin.approve', $payment) }}" method="POST"
                                          class="d-inline" onsubmit="return confirm('{{ trans('psclink::admin.payments.confirm_approve') }}')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="bi bi-check-lg"></i> {{ trans('psclink::admin.payments.approve') }}
                                        </button>
                                    </form>

                                    {{-- Refuse --}}
                                    <button type="button" class="btn btn-sm btn-danger ms-1"
                                            data-bs-toggle="modal"
                                            data-bs-target="#denyModal{{ $payment->id }}">
                                        <i class="bi bi-x-lg"></i> {{ trans('psclink::admin.payments.deny') }}
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif

        </div>
    </div>

    {{-- Deny Modals (außerhalb der Tabelle) --}}
    @foreach($payments as $payment)
        <div class="modal fade" id="denyModal{{ $payment->id }}" tabindex="-1"
             aria-labelledby="denyModalLabel{{ $payment->id }}" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <form action="{{ route('psclink.admin.deny', $payment) }}" method="POST">
                        @csrf
                        <div class="modal-header">
                            <h5 class="modal-title" id="denyModalLabel{{ $payment->id }}">
                                <i class="bi bi-x-circle text-danger"></i>
                                {{ trans('psclink::admin.payments.deny_title') }}
                                <span class="text-muted small">#{{ $payment->id }}</span>
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <p class="mb-3">
                                <strong>{{ trans('messages.fields.user') }}:</strong> {{ $payment->user->name }}<br>
                                <strong>{{ trans('psclink::admin.fields.card_amount') }}:</strong>
                                {{ number_format($payment->card_amount, 2) }} {{ $payment->currency }}
                            </p>
                            <div class="mb-0">
                                <label class="form-label fw-semibold" for="noteInput{{ $payment->id }}">
                                    {{ trans('psclink::admin.fields.admin_note') }}
                                    <span class="text-muted fw-normal">({{ trans('psclink::admin.payments.optional') }})</span>
                                </label>
                                <textarea class="form-control" id="noteInput{{ $payment->id }}" name="admin_note"
                                          rows="3" placeholder="{{ trans('psclink::admin.payments.note_placeholder') }}"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                {{ trans('messages.actions.cancel') }}
                            </button>
                            <button type="submit" class="btn btn-danger">
                                <i class="bi bi-x-lg"></i> {{ trans('psclink::admin.payments.deny') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach

@endsection
