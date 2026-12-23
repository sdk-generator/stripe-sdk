<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\DisputeCategories;
use \TypedArray\TypedCollection;

final class PaypalSellerProtectionDisputeCategories extends TypedCollection
{
    protected DisputeCategories $type;
}
