<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions\Pix\MandateOptions;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{PixAmountIncludesIof, PixSetupFutureUsage};

final class Pix extends DTO
{
    public PixAmountIncludesIof $amount_includes_iof;

    public int $expires_after_seconds;

    public MandateOptions $mandate_options;

    public PixSetupFutureUsage $setup_future_usage;
}
