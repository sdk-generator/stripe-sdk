<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\BillingCreditGrantsResourceScopePrices;
use \StripeSDK\Enums\PriceType;

final class BillingCreditGrantsResourceScope extends DTO
{
    public PriceType $price_type;

    public BillingCreditGrantsResourceScopePrices $prices;
}
