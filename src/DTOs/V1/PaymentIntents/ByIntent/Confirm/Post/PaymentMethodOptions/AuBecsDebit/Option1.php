<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AuBecsDebit;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\AuBecsDebit\Option1SetupFutureUsage;

final class Option1 extends DTO
{
    public Option1SetupFutureUsage $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;
}
