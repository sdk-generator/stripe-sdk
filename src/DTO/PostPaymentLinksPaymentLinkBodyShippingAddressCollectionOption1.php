<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostPaymentLinksPaymentLinkBodyShippingAddressCollectionOption1AllowedCountries;

final class PostPaymentLinksPaymentLinkBodyShippingAddressCollectionOption1 extends DTO
{
    #[Required]
    public PostPaymentLinksPaymentLinkBodyShippingAddressCollectionOption1AllowedCountries $allowed_countries;
}
