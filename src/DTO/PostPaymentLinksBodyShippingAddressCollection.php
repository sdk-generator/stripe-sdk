<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentLinksBodyShippingAddressCollectionAllowedCountries;

final class PostPaymentLinksBodyShippingAddressCollection extends DTO
{
    #[Required]
    public PostPaymentLinksBodyShippingAddressCollectionAllowedCountries $allowed_countries;
}
