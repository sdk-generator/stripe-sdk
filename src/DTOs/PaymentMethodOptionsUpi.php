<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ConfirmationTokenSetupFutureUsage;

final class PaymentMethodOptionsUpi extends DTO
{
    public ConfirmationTokenSetupFutureUsage $setup_future_usage;
}
