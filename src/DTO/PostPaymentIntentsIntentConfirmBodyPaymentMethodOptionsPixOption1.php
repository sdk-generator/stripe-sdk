<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{AmountIncludesIof, SetupFutureUsage3};

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsPixOption1 extends DTO
{
    public AmountIncludesIof $amount_includes_iof;

    public int $expires_after_seconds;

    public int $expires_at;

    public PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsPixOption1MandateOptions $mandate_options;

    public SetupFutureUsage3 $setup_future_usage;
}
