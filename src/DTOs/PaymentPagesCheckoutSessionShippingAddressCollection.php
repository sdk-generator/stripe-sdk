<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentPagesCheckoutSessionShippingAddressCollectionAllowedCountries;

final class PaymentPagesCheckoutSessionShippingAddressCollection extends DTO
{
    #[Required]
    public PaymentPagesCheckoutSessionShippingAddressCollectionAllowedCountries $allowed_countries;
}
