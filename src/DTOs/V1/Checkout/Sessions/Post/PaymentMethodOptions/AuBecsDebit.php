<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage2;

final class AuBecsDebit extends DTO
{
    public SetupFutureUsage2 $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;
}
