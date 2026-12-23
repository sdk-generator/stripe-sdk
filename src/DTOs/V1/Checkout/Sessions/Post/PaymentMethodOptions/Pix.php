<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Pix\MandateOptions;
use \StripeSDK\Enums\{AmountIncludesIof, SetupFutureUsage3};

final class Pix extends DTO
{
    public AmountIncludesIof $amount_includes_iof;

    public int $expires_after_seconds;

    public MandateOptions $mandate_options;

    public SetupFutureUsage3 $setup_future_usage;
}
