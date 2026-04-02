@extends('admin.layouts.admin')

@section('title', trans('psclink::admin.nav.config'))

@section('content')
    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 fw-bold text-primary">{{ trans('psclink::admin.nav.config') }}</h6>
        </div>
        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('psclink.admin.config.save') }}" method="POST">
                @csrf

                {{-- General --}}
                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3">
                    {{ trans('psclink::admin.config.general_heading') }}
                </h6>

                <div class="mb-4 form-check form-switch">
                    <input type="checkbox" class="form-check-input" id="hidePscCode"
                           name="hide_psc_code" @checked($hidePscCode)>
                    <label class="form-check-label" for="hidePscCode">
                        {{ trans('psclink::admin.config.hide_psc_code') }}
                        <small class="text-muted d-block">{{ trans('psclink::admin.config.hide_psc_code_hint') }}</small>
                    </label>
                </div>

                {{-- Discord --}}
                <h6 class="fw-bold text-secondary border-bottom pb-2 mb-3 mt-4">
                    {{ trans('psclink::admin.config.discord_heading') }}
                </h6>

                <div class="mb-3 form-check form-switch">
                    <input type="checkbox" class="form-check-input" id="discordSwitch"
                           name="discord_enabled" @checked($discordEnabled)
                           onchange="document.getElementById('discordOptions').classList.toggle('d-none', !this.checked)">
                    <label class="form-check-label" for="discordSwitch">
                        {{ trans('psclink::admin.config.discord_enabled') }}
                    </label>
                </div>

                <div id="discordOptions" class="{{ $discordEnabled ? '' : 'd-none' }}">
                    <div class="mb-4">
                        <label class="form-label" for="webhookInput">
                            {{ trans('psclink::admin.config.discord_webhook') }}
                        </label>
                        <input type="url"
                               class="form-control @error('discord_webhook') is-invalid @enderror"
                               id="webhookInput"
                               name="discord_webhook"
                               value="{{ old('discord_webhook', $discordWebhook) }}"
                               placeholder="https://discord.com/api/webhooks/...">
                        @error('discord_webhook')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <p class="fw-semibold mb-2">{{ trans('psclink::admin.config.notifications_heading') }}</p>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="notifyIncoming"
                               name="notify_incoming" @checked($notifyIncoming)>
                        <label class="form-check-label" for="notifyIncoming">
                            {{ trans('psclink::admin.config.notify_incoming') }}
                        </label>
                    </div>

                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" id="notifyApproved"
                               name="notify_approved" @checked($notifyApproved)>
                        <label class="form-check-label" for="notifyApproved">
                            {{ trans('psclink::admin.config.notify_approved') }}
                        </label>
                    </div>

                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="notifyDenied"
                               name="notify_denied" @checked($notifyDenied)>
                        <label class="form-check-label" for="notifyDenied">
                            {{ trans('psclink::admin.config.notify_denied') }}
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> {{ trans('messages.actions.save') }}
                </button>
            </form>
        </div>
    </div>
@endsection
