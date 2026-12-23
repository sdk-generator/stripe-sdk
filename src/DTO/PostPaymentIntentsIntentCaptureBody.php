<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostPaymentIntentsIntentCaptureBody extends DTO
{
    public PostPaymentIntentsIntentCaptureBodyAmountDetails $amount_details;

    public int $amount_to_capture;

    public int $application_fee_amount;

    public StringMap $expand;

    public bool $final_capture;

    public PostPaymentIntentsIntentCaptureBodyHooks $hooks;

    public string|stdClass $metadata;

    public string|PostPaymentIntentsIntentCaptureBodyPaymentDetailsOption1 $payment_details;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix;

    public PostPaymentIntentsIntentCaptureBodyTransferData $transfer_data;
}
