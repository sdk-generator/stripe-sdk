<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentFlowsPrivatePaymentMethodsKonbiniDetailsResourceStoreChain: string
{
    case Familymart = 'familymart';
    case Lawson = 'lawson';
    case Ministop = 'ministop';
    case Seicomart = 'seicomart';
}
