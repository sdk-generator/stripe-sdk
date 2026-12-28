<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{ConfirmationTokenSetupFutureUsage, PaymentIntentCaptureMethod};

final class PaymentIntentData extends DTO
{
    public PaymentIntentCaptureMethod $capture_method;

    #[Length(max: 1000)]
    public string $description;

    public StringMap $metadata;

    public ConfirmationTokenSetupFutureUsage $setup_future_usage;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix;

    #[Length(max: 5000)]
    public string $transfer_group;
}
