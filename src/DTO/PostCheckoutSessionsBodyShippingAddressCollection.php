<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostCheckoutSessionsBodyShippingAddressCollectionAllowedCountries;

final class PostCheckoutSessionsBodyShippingAddressCollection extends DTO
{
    #[Required]
    public PostCheckoutSessionsBodyShippingAddressCollectionAllowedCountries $allowed_countries;
}
