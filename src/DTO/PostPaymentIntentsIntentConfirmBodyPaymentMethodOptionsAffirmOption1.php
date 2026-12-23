<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod5, SetupFutureUsage2};

final class PostPaymentIntentsIntentConfirmBodyPaymentMethodOptionsAffirmOption1 extends DTO
{
    public CaptureMethod5 $capture_method;

    #[Length(max: 30)]
    public string $preferred_locale;

    public SetupFutureUsage2 $setup_future_usage;
}
