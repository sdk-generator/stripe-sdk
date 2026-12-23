<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage4;

final class PaymentMethodOptionsUpi extends DTO
{
    public SetupFutureUsage4 $setup_future_usage;
}
