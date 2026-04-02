<?php

namespace Azuriom\Plugin\PscLink\Controllers;

use Azuriom\Http\Controllers\Controller;
use Azuriom\Plugin\PscLink\Models\PscLinkPayment;
use Azuriom\Plugin\Shop\Cart\Cart;
use Azuriom\Plugin\Shop\Models\Payment as ShopPayment;
use Azuriom\Support\Discord\DiscordWebhook;
use Azuriom\Support\Discord\Embed;
use Illuminate\Http\Request;

class PscLinkController extends Controller
{
    public function showForm(Request $request)
    {
        $shopPaymentId = session('psclink_payment_id');

        if (! $shopPaymentId) {
            return redirect()->route('shop.cart.index');
        }

        $shopPayment = ShopPayment::find($shopPaymentId);

        if (! $shopPayment || ! $shopPayment->isPending()) {
            return redirect()->route('shop.cart.index');
        }

        return view('psclink::form', [
            'shopPaymentId' => $shopPaymentId,
            'amount'        => $shopPayment->price,
            'currency'      => $shopPayment->currency,
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'shop_payment_id' => ['required', 'integer'],
            'psc_code'        => ['required', 'string', 'regex:/^\d{4}[- ]?\d{4}[- ]?\d{4}[- ]?\d{4}$/'],
            'card_amount'     => ['required', 'numeric', 'min:0.01'],
        ]);

        $shopPaymentId = $request->input('shop_payment_id');
        $shopPayment   = ShopPayment::find($shopPaymentId);

        if (! $shopPayment || ! $shopPayment->isPending()) {
            return redirect()->route('shop.cart.index')
                ->with('error', trans('psclink::messages.error.invalid_payment'));
        }

        if ((int) session('psclink_payment_id') !== (int) $shopPaymentId) {
            abort(403);
        }

        $pscCode = preg_replace('/[^0-9]/', '', $request->input('psc_code'));

        $pscPayment = PscLinkPayment::create([
            'user_id'         => $request->user()->id,
            'shop_payment_id' => $shopPayment->id,
            'psc_code'        => $pscCode,
            'card_amount'     => $request->input('card_amount'),
            'required_amount' => $shopPayment->price,
            'currency'        => $shopPayment->currency,
            'status'          => 'pending',
        ]);

        $cart = Cart::fromSession($request->session());
        $cart->destroy();
        $request->session()->forget('psclink_payment_id');

        if (setting('psclink.discord_enabled', false) && setting('psclink.notify_incoming', true)) {
            $webhookUrl = setting('psclink.discord_webhook');
            if ($webhookUrl) {
                $shopPayment->load('items');

                $displayCode = setting('psclink.hide_psc_code', false)
                    ? '****-****-****-****'
                    : substr($pscCode, 0, 4).'-'.substr($pscCode, 4, 4).'-'.substr($pscCode, 8, 4).'-'.substr($pscCode, 12, 4);

                $packageText = $shopPayment->items->map(
                    fn ($item) => $item->name.($item->quantity > 1 ? ' x'.$item->quantity : '')
                )->join(', ') ?: '—';

                $embed = Embed::create()
                    ->title(trans('psclink::admin.discord.incoming', ['id' => $pscPayment->id]))
                    ->color('#f6c23e')
                    ->author($request->user()->name, null, $request->user()->getAvatar())
                    ->addField(trans('psclink::admin.discord.user'), $request->user()->name, true)
                    ->addField(trans('psclink::admin.discord.package'), $packageText.' — '.number_format($shopPayment->price, 2).' '.$shopPayment->currency, true)
                    ->addField(trans('psclink::admin.discord.psc_code'), $displayCode, false)
                    ->addField(trans('psclink::admin.discord.amount'), number_format((float) $request->input('card_amount'), 2).' '.$shopPayment->currency, true)
                    ->timestamp(now());

                rescue(fn () => DiscordWebhook::create()->addEmbed($embed)->send($webhookUrl));
            }
        }

        return redirect()->route('psclink.pending')
            ->with('success', trans('psclink::messages.submit.success'));
    }

    public function pending(Request $request)
    {
        $payments = PscLinkPayment::where('user_id', $request->user()->id)
            ->with('shopPayment')
            ->latest()
            ->get();

        return view('psclink::payments', ['payments' => $payments]);
    }
}

