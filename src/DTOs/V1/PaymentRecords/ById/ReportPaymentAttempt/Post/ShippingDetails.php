<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\PaymentRecords\ById\ReportPaymentAttempt\Post\ShippingDetails\Address;

final class ShippingDetails extends DTO
{
    public Address $address;

    #[Length(max: 5000)]
    public string $name;

    public string $phone;
}
