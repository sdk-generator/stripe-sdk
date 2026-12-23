<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentLinksBodyShippingAddressCollectionAllowedCountries;

final class ShippingAddressCollection extends DTO
{
    #[Required]
    public PostPaymentLinksBodyShippingAddressCollectionAllowedCountries $allowed_countries;
}
