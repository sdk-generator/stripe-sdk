<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentPagesPrivateCardPaymentMethodOptionsResourceRestrictionsFundingTypesBlocked: string
{
    case Credit = 'credit';
    case Debit = 'debit';
    case Prepaid = 'prepaid';
}
