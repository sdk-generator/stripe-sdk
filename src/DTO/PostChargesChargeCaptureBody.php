<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostChargesChargeCaptureBody extends DTO
{
    public int $amount;

    public int $application_fee;

    public int $application_fee_amount;

    public StringMap $expand;

    public string $receipt_email;

    #[Length(max: 22)]
    public string $statement_descriptor;

    #[Length(max: 22)]
    public string $statement_descriptor_suffix;

    public PostChargesChargeCaptureBodyTransferData $transfer_data;

    public string $transfer_group;
}
