@extends('layouts.app')

@section('title', trans('psclink::messages.title'))

@section('content')
    <div class="container content">
        <h1>{{ trans('psclink::messages.title') }}</h1>

        <p>{{ trans('psclink::messages.welcome') }}</p>

        <a href="{{ route('psclink.pending') }}" class="btn btn-primary">
            {{ trans('psclink::messages.my_payments') }}
        </a>
    </div>
@endsection
