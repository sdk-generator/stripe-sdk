<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Capture;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Capture\Post\{AmountDetails, Hooks, TransferData};
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\Capture\Post\PaymentDetails\Option1;

final class Post extends DTO
{
    public AmountDetails $amount_details;

    public int $amount_to_capture;

    public int $application_fee_amount;

    public StringMap $expand;

    public bool $final_capture;

    public Hooks $hooks;

    public string|stdClass $metadata;

    public string|Option1 $payment_details;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix;

    public TransferData $transfer_data;
}
