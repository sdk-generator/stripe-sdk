<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Quotes\ByQuote\Post\InvoiceSettings;

enum IssuerType: string
{
    case Account = 'account';
    case SelfModel = 'self';
}
