<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostChargesChargeBody extends DTO
{
    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 40000)]
    public string $description;

    public StringMap $expand;

    public PostChargesChargeBodyFraudDetails $fraud_details;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $receipt_email;

    public PostChargesChargeBodyShipping $shipping;

    public string $transfer_group;
}
