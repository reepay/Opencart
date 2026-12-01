<?php

// Heading
$_['heading_title'] = 'Frisbii Payments';

// Text
$_['text_extension'] = 'Extensions';
$_['text_success']   = 'Frisbii Payments settings has been saved';
$_['error_permission'] = 'Warning: You do not have permission to modify Frisbii Payments!';

$_['text_reepay_checkout'] = '<a target="_BLANK" href="https://frisbii.com/"><img src="view/image/payment/reepay.png" alt="Frisbii Payments" title="Frisbii Payments" style="border:1px solid #EEEEEE;width:57px;height:27px;" /></a>';

// Entry
$_['entry_total']                = 'Total';
$_['entry_order_status']         = 'Order Status';
$_['entry_geo_zone']             = 'Geo Zone';
$_['entry_status']               = 'Status';
$_['entry_sort_order']           = 'Sort Order';
$_['entry_private_key_live']     = 'Private key live';
$_['entry_private_key_test']     = 'Private key test';
$_['entry_payment_method_title'] = 'Payment method title';
$_['entry_checkout_type']        = 'Checkout type';
$_['entry_order_lines']          = 'Include order lines';
$_['entry_test']                 = 'Test mode';
$_['entry_payment_methods']      = 'Payment types';
$_['entry_payment_logos']        = 'Payment logos';
$_['entry_instant_settle']       = 'Instant settle';
$_['entry_debug_mode_test']      = 'Debug';

// Order panel — invoice detail
$_['text_reepay_order_detail_caption'] = 'Frisbii Payments Payment';

// Order panel — actions
$_['actions']         = 'Actions';
$_['capture']         = 'Capture';
$_['refund']          = 'Refund';
$_['cancel']          = 'Cancel';
$_['Order_id']        = 'Order id';
$_['transaction_id']  = 'Transaction id';
$_['invoice_state']   = 'State';
$_['total_authorized']= 'Authorized amount';
$_['total_settled']   = 'Settled Amount';
$_['total_refunded']  = 'Refunded Amount';
$_['Payment_type']    = 'Payment type';
$_['card_exp_date']   = 'Card expire date';
$_['Masked_card']     = 'Masked card';

// Transactions table
$_['reepay_transactions'] = 'Transactions';
$_['th_type']             = 'Type';
$_['th_state']            = 'State';
$_['th_amount']           = 'Amount';
$_['th_transaction_id']   = 'Transaction id';

// Webhook
$_['text_webhook_url']              = 'Webhook URL';
$_['text_webhook_url_help']         = 'Copy this URL into your Frisbii dashboard under Webhooks.';
$_['entry_order_status_authorized'] = 'Order Status — Authorized';
$_['entry_order_status_settled']    = 'Order Status — Settled';
$_['entry_order_status_cancelled']  = 'Order Status — Cancelled';
$_['entry_order_status_refunded']   = 'Order Status — Refunded';
$_['entry_order_status_mismatch']   = 'Order status for payment mismatch';
$_['error_order_status_mismatch']   = 'Order status for payment mismatch must not be a status that means the order is paid (processing, complete, authorized or settled status).';
$_['help_order_status_mismatch']    ='Used when an order changed while its Frisbii payment was confirmed, so the paid amount does not match the order. Do not choose a status that means the order is paid.';

// Order panel — payment does not match the order (invoice amount, order total)
$_['text_payment_mismatch'] = 'Payment mismatch: Frisbii invoice %s, order total %s. Do not ship this order before you have checked the payment.';
