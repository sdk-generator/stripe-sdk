<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\BancontactSetupFutureUsage;

final class Bancontact extends DTO
{
    public BancontactSetupFutureUsage $setup_future_usage;
}
