<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Customers\ByCustomer\Subscriptions\Post\InvoiceSettings;

enum IssuerType: string
{
    case Account = 'account';
    case SelfModel = 'self';
}
