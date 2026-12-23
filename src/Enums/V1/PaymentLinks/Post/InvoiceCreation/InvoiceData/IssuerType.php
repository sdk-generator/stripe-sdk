<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentLinks\Post\InvoiceCreation\InvoiceData;

enum IssuerType: string
{
    case Account = 'account';
    case SelfModel = 'self';
}
