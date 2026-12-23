<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentPagesCheckoutSessionTaxIdCollectionRequired: string
{
    case IfSupported = 'if_supported';
    case NeverModel = 'never';
}
