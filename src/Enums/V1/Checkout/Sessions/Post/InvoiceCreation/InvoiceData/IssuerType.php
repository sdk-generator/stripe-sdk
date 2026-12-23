<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Checkout\Sessions\Post\InvoiceCreation\InvoiceData;

enum IssuerType: string
{
    case Account = 'account';
    case SelfModel = 'self';
}
