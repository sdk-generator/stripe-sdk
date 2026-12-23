<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\PaymentLinks\ByPaymentLink\Post;

enum TaxIdCollectionRequired: string
{
    case IfSupported = 'if_supported';
    case NeverModel = 'never';
}
