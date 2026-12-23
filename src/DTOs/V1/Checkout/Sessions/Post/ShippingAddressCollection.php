<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Checkout\Sessions\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsBodyShippingAddressCollectionAllowedCountries;

final class ShippingAddressCollection extends DTO
{
    #[Required]
    public PostCheckoutSessionsBodyShippingAddressCollectionAllowedCountries $allowed_countries;
}
