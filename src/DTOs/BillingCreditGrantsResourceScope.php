<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\BillingCreditGrantsResourceApplicablePriceArray;
use \StripeSDK\Enums\PriceType;

final class BillingCreditGrantsResourceScope extends DTO
{
    public PriceType $price_type;

    public BillingCreditGrantsResourceApplicablePriceArray $prices;
}
