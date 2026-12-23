<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\NzBankAccount;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage7;

final class Option1 extends DTO
{
    public SetupFutureUsage7 $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;
}
