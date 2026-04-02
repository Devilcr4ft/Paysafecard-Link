<?php

namespace Azuriom\Plugin\PscLink\Payment;

use Azuriom\Plugin\Shop\Cart\Cart;
use Azuriom\Plugin\Shop\Models\Gateway;
use Azuriom\Plugin\Shop\Payment\PaymentMethod;
use Illuminate\Http\Request;

class PscLinkMethod extends PaymentMethod
{
    protected $id = 'psclink';

    protected $name = 'Paysafecard Link';

    public function __construct(?Gateway $gateway)
    {
        parent::__construct($gateway);
    }

    public function startPayment(Cart $cart, float $amount, string $currency)
    {
        $payment = $this->createPayment($cart, $amount, $currency);

        session(['psclink_payment_id' => $payment->id]);

        return view('psclink::form', [
            'shopPaymentId' => $payment->id,
            'amount'        => $amount,
            'currency'      => $currency,
        ]);
    }

    public function notification(Request $request, ?string $paymentId)
    {
        abort(404);
    }

    public function view(): string
    {
        return 'psclink::admin.gateway';
    }

    public function rules(): array
    {
        return [];
    }

    public function image(): string
    {
        return plugin_asset('psclink', 'paysafecard.svg');
    }
}
