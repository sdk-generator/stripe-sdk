<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Subscriptions\Get;

enum QueryCollectionMethod: string
{
    case ChargeAutomatically = 'charge_automatically';
    case SendInvoice = 'send_invoice';
}
