<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\ProrationDiscounts;

final class SubscriptionsResourceBillingModeFlexible extends DTO
{
    public ProrationDiscounts $proration_discounts;
}
