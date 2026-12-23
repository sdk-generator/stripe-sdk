<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentMethodOptions;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\V1\Checkout\Sessions\Post\PaymentMethodOptions\{KakaoPayCaptureMethod, KakaoPaySetupFutureUsage};

final class KakaoPay extends DTO
{
    public KakaoPayCaptureMethod $capture_method;

    public KakaoPaySetupFutureUsage $setup_future_usage;
}
