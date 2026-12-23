<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum SetupIntentPaymentMethodOptionsMandateOptionsAcssDebitTransactionType: string
{
    case Business = 'business';
    case Personal = 'personal';
}
