<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Charges\ByCharge;

use \stdClass;
use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Charges\ByCharge\Post\{FraudDetails, Shipping};

final class Post extends DTO
{
    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 40000)]
    public string $description;

    public StringMap $expand;

    public FraudDetails $fraud_details;

    public string|stdClass $metadata;

    #[Length(max: 5000)]
    public string $receipt_email;

    public Shipping $shipping;

    public string $transfer_group;
}
