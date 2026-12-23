<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Pix;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Confirm\Post\PaymentMethodOptions\Pix\Option1\MandateOptions;
use \StripeSDK\Enums\{AmountIncludesIof, SetupFutureUsage3};

final class Option1 extends DTO
{
    public AmountIncludesIof $amount_includes_iof;

    public int $expires_after_seconds;

    public int $expires_at;

    public MandateOptions $mandate_options;

    public SetupFutureUsage3 $setup_future_usage;
}
