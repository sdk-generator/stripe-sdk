<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod, SetupFutureUsage2};

final class PaymentMethodOptionsAffirm extends DTO
{
    public CaptureMethod $capture_method;

    #[Length(max: 30)]
    public string $preferred_locale;

    public SetupFutureUsage2 $setup_future_usage;
}
