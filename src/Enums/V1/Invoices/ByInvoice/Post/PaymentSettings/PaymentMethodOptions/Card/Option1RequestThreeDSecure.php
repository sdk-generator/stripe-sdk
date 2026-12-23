<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Invoices\ByInvoice\Post\PaymentSettings\PaymentMethodOptions\Card;

enum Option1RequestThreeDSecure: string
{
    case Any = 'any';
    case Automatic = 'automatic';
    case Challenge = 'challenge';
}
