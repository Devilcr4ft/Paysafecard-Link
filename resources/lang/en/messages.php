<?php

return [
    'title'      => 'Paysafecard Link',
    'welcome'    => 'Welcome to the Paysafecard Link plugin.',
    'my_payments' => 'My Paysafecard Payments',
    'no_payments' => 'You have no Paysafecard payments yet.',

    'payment' => [
        'title'              => 'Paysafecard Payment',
        'total'              => 'Amount to pay',
        'code_label'         => '16-digit Paysafecard code',
        'code_hint'          => 'Enter the 16-digit code printed on your Paysafecard.',
        'amount_label'       => 'Amount on your Paysafecard',
        'custom'             => 'Custom',
        'custom_placeholder' => 'Enter amount…',
        'submit'             => 'Submit payment',
    ],

    'status' => [
        'pending'  => 'Pending review',
        'approved' => 'Approved',
        'denied'   => 'Denied',
    ],

    'fields' => [
        'card_amount'     => 'Card amount',
        'required_amount' => 'Order amount',
    ],

    'submit' => [
        'success' => 'Your Paysafecard payment has been submitted and is awaiting review.',
    ],

    'error' => [
        'invalid_payment' => 'Invalid or expired payment session. Please try again.',
    ],
];
