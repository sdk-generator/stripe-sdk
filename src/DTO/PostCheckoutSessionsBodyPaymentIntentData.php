<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{CaptureMethod2, SetupFutureUsage4};

final class PostCheckoutSessionsBodyPaymentIntentData extends DTO
{
    public int $application_fee_amount;

    public CaptureMethod2 $capture_method;

    #[Length(max: 1000)]
    public string $description;

    public StringMap $metadata;

    public string $on_behalf_of;

    public string $receipt_email;

    public SetupFutureUsage4 $setup_future_usage;

    public PostCheckoutSessionsBodyPaymentIntentDataShipping $shipping;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix;

    public PostCheckoutSessionsBodyPaymentIntentDataTransferData $transfer_data;

    public string $transfer_group;
}
