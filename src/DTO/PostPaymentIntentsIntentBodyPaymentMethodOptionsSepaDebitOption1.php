<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage7;

final class PostPaymentIntentsIntentBodyPaymentMethodOptionsSepaDebitOption1 extends DTO
{
    public PostPaymentIntentsIntentBodyPaymentMethodOptionsSepaDebitOption1MandateOptions $mandate_options;

    public SetupFutureUsage7 $setup_future_usage;

    #[Length(max: 5000)]
    public string $target_date;
}
