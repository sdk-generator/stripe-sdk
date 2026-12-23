<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\CheckoutKonbiniPaymentMethodOptionsSetupFutureUsage;

final class CheckoutKonbiniPaymentMethodOptions extends DTO
{
    public ?int $expires_after_days;

    public CheckoutKonbiniPaymentMethodOptionsSetupFutureUsage $setup_future_usage;
}
