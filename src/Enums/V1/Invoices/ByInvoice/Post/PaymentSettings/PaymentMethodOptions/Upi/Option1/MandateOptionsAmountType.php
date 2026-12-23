<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\Upi\Option1;

enum MandateOptionsAmountType: string
{
    case Fixed = 'fixed';
    case Maximum = 'maximum';
}
