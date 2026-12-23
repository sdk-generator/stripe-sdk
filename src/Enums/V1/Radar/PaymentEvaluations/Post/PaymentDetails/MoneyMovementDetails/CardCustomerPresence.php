<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Radar\PaymentEvaluations\Post\PaymentDetails\MoneyMovementDetails;

enum CardCustomerPresence: string
{
    case OffSession = 'off_session';
    case OnSession = 'on_session';
}
