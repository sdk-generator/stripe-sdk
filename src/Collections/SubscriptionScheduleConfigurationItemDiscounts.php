<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\StackableDiscountWithDiscountSettings;
use \TypedArray\TypedCollection;

final class SubscriptionScheduleConfigurationItemDiscounts extends TypedCollection
{
    protected StackableDiscountWithDiscountSettings $type;
}
