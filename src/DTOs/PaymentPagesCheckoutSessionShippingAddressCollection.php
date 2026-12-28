<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentPagesCheckoutSessionShippingAddressCollection\AllowedCountries;

final class PaymentPagesCheckoutSessionShippingAddressCollection extends DTO
{
    #[Required]
    public AllowedCountries $allowed_countries;
}
