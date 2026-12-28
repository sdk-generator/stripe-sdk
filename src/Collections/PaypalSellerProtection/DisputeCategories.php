<?php
declare(strict_types=1);

namespace StripeSDK\Collections\PaypalSellerProtection;

use \StripeSDK\Enums\PaypalSellerProtectionDisputeCategories;
use \TypedArray\TypedCollection;

final class DisputeCategories extends TypedCollection
{
    protected PaypalSellerProtectionDisputeCategories $type;
}
