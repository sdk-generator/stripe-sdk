<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\RestrictedFeatures;
use \TypedArray\TypedCollection;

final class TreasuryFinancialAccountRestrictedFeatures extends TypedCollection
{
    protected RestrictedFeatures $type;
}
