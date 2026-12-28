<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\PaymentIntents\ByIntent\IncrementAuthorization\Post\{
    AmountDetails, Hooks, PaymentDetails, TransferData
};

final class Post extends DTO
{
    #[Required]
    public int $amount;

    public AmountDetails $amount_details;

    public int $application_fee_amount;

    #[Length(max: 1000)]
    public string $description;

    public StringMap $expand;

    public Hooks $hooks;

    public StringMap $metadata;

    public PaymentDetails $payment_details;

    #[Length(max: 22)]
    public string $statement_descriptor;

    public TransferData $transfer_data;
}
