<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Pix;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Pix\Option1\MandateOptions;
use \StripeSDK\Enums\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Pix\{
    Option1AmountIncludesIof, Option1SetupFutureUsage
};

final class Option1 extends DTO
{
    public Option1AmountIncludesIof $amount_includes_iof;

    public int $expires_after_seconds;

    public int $expires_at;

    public MandateOptions $mandate_options;

    public Option1SetupFutureUsage $setup_future_usage;
}
