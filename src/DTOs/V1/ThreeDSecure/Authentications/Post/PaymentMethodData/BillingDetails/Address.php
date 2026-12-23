<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ThreeDSecure\Authentications\Post\PaymentMethodData\BillingDetails;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Address extends DTO
{
    #[Length(max: 50)]
    public string $city;

    #[Length(max: 5000)]
    public string $country;

    #[Length(max: 50)]
    public string $line1;

    #[Length(max: 50)]
    public string $line2;

    #[Length(max: 16)]
    public string $postal_code;

    #[Length(max: 3)]
    public string $state;
}
