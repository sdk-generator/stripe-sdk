<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\ByInvoice;

enum PostCollectionMethod: string
{
    case ChargeAutomatically = 'charge_automatically';
    case SendInvoice = 'send_invoice';
}
