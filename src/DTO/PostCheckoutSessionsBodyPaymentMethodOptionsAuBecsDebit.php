<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage2;

final class PostCheckoutSessionsBodyPaymentMethodOptionsAuBecsDebit extends DTO
{
    public SetupFutureUsage2 $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;
}
