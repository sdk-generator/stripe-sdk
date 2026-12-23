<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Treasury\OutboundPayments\Post\DestinationPaymentMethodData;

enum UsBankAccountAccountHolderType: string
{
    case Company = 'company';
    case Individual = 'individual';
}
