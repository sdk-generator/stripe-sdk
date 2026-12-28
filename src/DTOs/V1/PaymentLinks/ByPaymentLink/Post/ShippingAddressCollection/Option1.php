<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post\ShippingAddressCollection;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\PaymentLinks\ByPaymentLink\Post\ShippingAddressCollection\Option1\AllowedCountries;

final class Option1 extends DTO
{
    #[Required]
    public AllowedCountries $allowed_countries;
}
