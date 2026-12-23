<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum PaymentIntentPaymentMethodOptionsMandateOptionsAcssDebitTransactionType: string
{
    case Business = 'business';
    case Personal = 'personal';
}
