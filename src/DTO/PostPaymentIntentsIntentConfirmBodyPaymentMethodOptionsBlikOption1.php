<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\SetupFutureUsage6;

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsBlikOption1 extends DTO
{
    #[Length(max: 5000)]
    public string $code;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsBlikOption1MandateOptions $mandate_options;

    public SetupFutureUsage6 $setup_future_usage;
}
