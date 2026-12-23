<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{CaptureMethod, SetupFutureUsage2};

final class PaymentMethodOptionsAfterpayClearpay extends DTO
{
    public CaptureMethod $capture_method;

    #[Length(max: 5000), NullableField]
    public ?string $reference;

    public SetupFutureUsage2 $setup_future_usage;
}
