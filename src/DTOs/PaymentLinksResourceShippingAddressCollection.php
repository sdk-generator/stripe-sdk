<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentLinksResourceShippingAddressCollectionAllowedCountries;

final class PaymentLinksResourceShippingAddressCollection extends DTO
{
    #[Required]
    public PaymentLinksResourceShippingAddressCollectionAllowedCountries $allowed_countries;
}
