<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum ThreeDSecureStandaloneResourceFutureUsageType: string
{
    case CardOnFile = 'card_on_file';
    case Installment = 'installment';
    case Recurring = 'recurring';
}
