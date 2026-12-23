<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{CaptureMethod2, SetupFutureUsage4};

final class PaymentIntentData extends DTO
{
    public CaptureMethod2 $capture_method;

    #[Length(max: 1000)]
    public string $description;

    public StringMap $metadata;

    public SetupFutureUsage4 $setup_future_usage;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix;

    #[Length(max: 5000)]
    public string $transfer_group;
}
