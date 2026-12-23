<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\AcssDebit\Option1;

enum MandateOptionsTransactionType: string
{
    case Business = 'business';
    case Personal = 'personal';
}
