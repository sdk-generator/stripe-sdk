<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutBancontactPaymentMethodOptionsSetupFutureUsage;

final class CheckoutBancontactPaymentMethodOptions extends DTO
{
    public CheckoutBancontactPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
