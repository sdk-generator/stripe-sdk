<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{CaptureMethod2, SetupFutureUsage4};

final class PaymentLinksResourcePaymentIntentData extends DTO
{
    public ?CaptureMethod2 $capture_method;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required]
    public StringMap $metadata;

    public ?SetupFutureUsage4 $setup_future_usage;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor_suffix;

    #[Length(max: 5000), NullableField]
    public ?string $transfer_group;
}
