<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Checkout\Sessions\Post\PaymentIntentData\{Shipping, TransferData};
use \StripeSDK\Enums\{ConfirmationTokenSetupFutureUsage, PaymentIntentCaptureMethod};

final class PaymentIntentData extends DTO
{
    public int $application_fee_amount;

    public PaymentIntentCaptureMethod $capture_method;

    #[Length(max: 1000)]
    public string $description;

    public StringMap $metadata;

    public string $on_behalf_of;

    public string $receipt_email;

    public ConfirmationTokenSetupFutureUsage $setup_future_usage;

    public Shipping $shipping;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix;

    public TransferData $transfer_data;

    public string $transfer_group;
}
