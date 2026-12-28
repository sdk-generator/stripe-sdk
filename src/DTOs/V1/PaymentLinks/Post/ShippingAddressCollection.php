<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\V1\PaymentLinks\Post\ShippingAddressCollection\AllowedCountries;

final class ShippingAddressCollection extends DTO
{
    #[Required]
    public AllowedCountries $allowed_countries;
}
