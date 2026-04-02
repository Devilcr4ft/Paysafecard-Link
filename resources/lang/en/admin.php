<?php

return [
    'nav' => [
        'title'    => 'Paysafecard Link',
        'config'   => 'Config',
        'pending'  => 'Pending',
        'approved' => 'Approved',
        'denied'   => 'Denied',
        'product'  => 'Product',
    ],

    'config' => [
        'saved'                 => 'Configuration saved successfully.',
        'general_heading'       => 'General',
        'hide_psc_code'         => 'Hide PSC code in Discord notifications',
        'hide_psc_code_hint'    => 'The code will appear as ****-****-****-**** in incoming payment notifications.',
        'discord_heading'       => 'Discord Notifications',
        'discord_enabled'       => 'Enable Discord notifications',
        'discord_webhook'       => 'Webhook URL',
        'notifications_heading' => 'Send notification for',
        'notify_incoming'       => 'Incoming payments',
        'notify_approved'       => 'Payment approved',
        'notify_denied'         => 'Payment denied',
    ],

    'gateway' => [
        'info' => 'Users submit their Paysafecard code and card balance. An admin must approve or deny each payment.',
    ],

    'payments' => [
        'empty'            => 'No payments found.',
        'approve'          => 'Accept',
        'deny'             => 'Refuse',
        'deny_title'       => 'Refuse payment',
        'optional'         => 'optional',
        'confirm_approve'  => 'Are you sure you want to accept this payment? The order will be delivered immediately.',
        'approved_success' => 'Payment accepted and order delivered.',
        'denied_success'   => 'Payment refused.',
        'note_placeholder' => 'Optional reason for refusal…',
    ],

    'fields' => [
        'psc_code'        => 'PSC Code',
        'card_amount'     => 'Card amount',
        'required_amount' => 'Order amount',
        'admin_note'      => 'Admin note',
        'reviewed_by'     => 'Reviewed by',
        'reviewed_at'     => 'Reviewed at',
    ],

    'discord' => [
        'incoming' => 'New Paysafecard Payment #:id',
        'approved' => 'Paysafecard payment #:id approved',
        'denied'   => 'Paysafecard payment #:id denied',
        'user'     => 'User',
        'package'  => 'Package & Price',
        'psc_code' => 'PSC Code',
        'amount'   => 'Card Amount',
    ],
];
