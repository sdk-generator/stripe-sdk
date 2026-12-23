<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptInformational\Post\ShippingDetails;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttemptInformational\Post\ShippingDetails\Option1\Address;

final class Option1 extends DTO
{
    public Address $address;

    #[Length(max: 5000)]
    public string $name;

    public string $phone;
}
