<?php

namespace Azuriom\Plugin\PscLink\Controllers\Admin;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Models\Setting;
use Azuriom\Plugin\PscLink\Models\PscLinkPayment;
use Azuriom\Support\Discord\DiscordWebhook;
use Azuriom\Support\Discord\Embed;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class AdminPscLinkController extends Controller
{
    public function config()
    {
        return view('psclink::admin.config', [
            'discordEnabled' => setting('psclink.discord_enabled', false),
            'discordWebhook' => setting('psclink.discord_webhook', ''),
            'hidePscCode'    => setting('psclink.hide_psc_code', false),
            'notifyIncoming' => setting('psclink.notify_incoming', true),
            'notifyApproved' => setting('psclink.notify_approved', true),
            'notifyDenied'   => setting('psclink.notify_denied', true),
        ]);
    }

    public function saveConfig(Request $request)
    {
        $data = $this->validate($request, [
            'discord_webhook' => ['nullable', 'url', 'max:500'],
        ]);

        Setting::updateSettings([
            'psclink.discord_enabled' => $request->boolean('discord_enabled'),
            'psclink.discord_webhook' => $data['discord_webhook'] ?? null,
            'psclink.hide_psc_code'   => $request->boolean('hide_psc_code'),
            'psclink.notify_incoming' => $request->boolean('notify_incoming'),
            'psclink.notify_approved' => $request->boolean('notify_approved'),
            'psclink.notify_denied'   => $request->boolean('notify_denied'),
        ]);

        return redirect()->route('psclink.admin.config')
            ->with('success', trans('psclink::admin.config.saved'));
    }

    public function pending()
    {
        $payments = PscLinkPayment::pending()
            ->with(['user', 'shopPayment.items'])
            ->latest()
            ->get();

        return view('psclink::admin.pending', ['payments' => $payments]);
    }

    public function approved()
    {
        $payments = PscLinkPayment::approved()
            ->with(['user', 'reviewer', 'shopPayment.items'])
            ->latest()
            ->get();

        return view('psclink::admin.approved', ['payments' => $payments]);
    }

    public function denied()
    {
        $payments = PscLinkPayment::denied()
            ->with(['user', 'reviewer', 'shopPayment.items'])
            ->latest()
            ->get();

        return view('psclink::admin.denied', ['payments' => $payments]);
    }

    public function approve(Request $request, PscLinkPayment $pscPayment)
    {
        abort_if(! $pscPayment->isPending(), 422);

        $pscPayment->update([
            'status'      => 'approved',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        if ($pscPayment->shopPayment) {
            $pscPayment->shopPayment->deliver();
        }

        $this->sendDiscordNotification($pscPayment, 'approved');

        return redirect()->route('psclink.admin.pending')
            ->with('success', trans('psclink::admin.payments.approved_success'));
    }

    public function deny(Request $request, PscLinkPayment $pscPayment)
    {
        abort_if(! $pscPayment->isPending(), 422);

        $data = $this->validate($request, [
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $pscPayment->update([
            'status'      => 'denied',
            'admin_note'  => $data['admin_note'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        if ($pscPayment->shopPayment && $pscPayment->shopPayment->isPending()) {
            $pscPayment->shopPayment->update(['status' => 'error']);
        }

        $this->sendDiscordNotification($pscPayment, 'denied');

        return redirect()->route('psclink.admin.pending')
            ->with('success', trans('psclink::admin.payments.denied_success'));
    }

    private function sendDiscordNotification(PscLinkPayment $pscPayment, string $action): void
    {
        if (! setting('psclink.discord_enabled', false)) {
            return;
        }

        if (! setting('psclink.notify_'.$action, true)) {
            return;
        }

        $webhook = setting('psclink.discord_webhook');

        if (! $webhook) {
            return;
        }

        $color  = $action === 'approved' ? '#28a745' : '#dc3545';
        $title  = trans('psclink::admin.discord.'.$action, ['id' => $pscPayment->id]);

        $embed = Embed::create()
            ->title($title)
            ->color($color)
            ->author($pscPayment->user->name, null, $pscPayment->user->getAvatar())
            ->addField(trans('psclink::admin.fields.card_amount'), number_format($pscPayment->card_amount, 2).' '.$pscPayment->currency, true)
            ->addField(trans('psclink::admin.fields.required_amount'), number_format($pscPayment->required_amount, 2).' '.$pscPayment->currency, true)
            ->timestamp(now());

        rescue(fn () => DiscordWebhook::create()->addEmbed($embed)->send($webhook));
    }
}

