<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PaypalSellerProtectionDisputeCategoriesItem;
use \TypedArray\TypedCollection;

final class PaypalSellerProtectionDisputeCategories extends TypedCollection
{
    protected PaypalSellerProtectionDisputeCategoriesItem $type;
}
