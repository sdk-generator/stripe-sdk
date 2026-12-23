<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\CustomerSessions\Post\Components\PaymentElement;

enum FeaturesPaymentMethodSaveUsage: string
{
    case OffSession = 'off_session';
    case OnSession = 'on_session';
}
