<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum OutboundPaymentsPaymentMethodDetailsUsBankAccountAccountHolderType: string
{
    case Company = 'company';
    case Individual = 'individual';
}
