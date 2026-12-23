<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\StackableDiscountWithDiscountSettingsAndDiscountEnd;
use \TypedArray\TypedCollection;

final class SubscriptionSchedulePhaseConfigurationDiscounts extends TypedCollection
{
    protected StackableDiscountWithDiscountSettingsAndDiscountEnd $type;
}
