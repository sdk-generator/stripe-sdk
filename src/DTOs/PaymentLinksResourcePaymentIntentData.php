<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{ConfirmationTokenSetupFutureUsage, PaymentIntentCaptureMethod};

final class PaymentLinksResourcePaymentIntentData extends DTO
{
    public ?PaymentIntentCaptureMethod $capture_method;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    #[Required]
    public StringMap $metadata;

    public ?ConfirmationTokenSetupFutureUsage $setup_future_usage;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor;

    #[Length(max: 5000), NullableField]
    public ?string $statement_descriptor_suffix;

    #[Length(max: 5000), NullableField]
    public ?string $transfer_group;
}
