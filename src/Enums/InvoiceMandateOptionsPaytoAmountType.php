<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum InvoiceMandateOptionsPaytoAmountType: string
{
    case Fixed = 'fixed';
    case Maximum = 'maximum';
}
