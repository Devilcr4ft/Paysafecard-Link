@extends('layouts.app')

@section('title', trans('psclink::messages.my_payments'))

@section('content')
    <div class="container content">
        <h1>{{ trans('psclink::messages.my_payments') }}</h1>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="bi bi-check-circle"></i> {{ session('success') }}
            </div>
        @endif

        @if($payments->isEmpty())
            <div class="alert alert-info">
                <i class="bi bi-info-circle"></i> {{ trans('psclink::messages.no_payments') }}
            </div>
        @else
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">{{ trans('psclink::messages.fields.card_amount') }}</th>
                                <th scope="col">{{ trans('psclink::messages.fields.required_amount') }}</th>
                                <th scope="col">{{ trans('messages.fields.status') }}</th>
                                <th scope="col">{{ trans('messages.fields.date') }}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($payments as $payment)
                                <tr>
                                    <th scope="row">{{ $payment->id }}</th>
                                    <td>{{ number_format($payment->card_amount, 2) }} {{ $payment->currency }}</td>
                                    <td>{{ number_format($payment->required_amount, 2) }} {{ $payment->currency }}</td>
                                    <td>
                                        <span class="badge bg-{{ $payment->statusColor() }}">
                                            {{ trans('psclink::messages.status.'.$payment->status) }}
                                        </span>
                                    </td>
                                    <td>{{ format_date($payment->created_at, true) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
@endsection
