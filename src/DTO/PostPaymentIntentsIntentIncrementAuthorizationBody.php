<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostPaymentIntentsIntentIncrementAuthorizationBody extends DTO
{
    #[Required]
    public int $amount;

    public PostPaymentIntentsIntentIncrementAuthorizationBodyAmountDetails $amount_details;

    public int $application_fee_amount;

    #[Length(max: 1000)]
    public string $description;

    public StringMap $expand;

    public PostPaymentIntentsIntentIncrementAuthorizationBodyHooks $hooks;

    public StringMap $metadata;

    public PostPaymentIntentsIntentIncrementAuthorizationBodyPaymentDetails $payment_details;

    #[Length(max: 22)]
    public string $statement_descriptor;

    public PostPaymentIntentsIntentIncrementAuthorizationBodyTransferData $transfer_data;
}
