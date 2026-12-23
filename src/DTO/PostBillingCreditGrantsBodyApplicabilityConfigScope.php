<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostBillingCreditGrantsBodyApplicabilityConfigScopePrices;
use \StripeSDK\Enums\PriceType;

final class PostBillingCreditGrantsBodyApplicabilityConfigScope extends DTO
{
    public PriceType $price_type;

    public PostBillingCreditGrantsBodyApplicabilityConfigScopePrices $prices;
}
