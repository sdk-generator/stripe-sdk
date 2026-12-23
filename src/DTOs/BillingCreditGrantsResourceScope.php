<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\BillingCreditGrantsResourceScopePrices;
use \StripeSDK\Enums\BillingCreditGrantsResourceScopePriceType;

final class BillingCreditGrantsResourceScope extends DTO
{
    public BillingCreditGrantsResourceScopePriceType $price_type;

    public BillingCreditGrantsResourceScopePrices $prices;
}
