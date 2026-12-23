<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Treasury\FinancialAccountRestrictedFeatures;
use \TypedArray\TypedCollection;

final class TreasuryFinancialAccountRestrictedFeatures extends TypedCollection
{
    protected FinancialAccountRestrictedFeatures $type;
}
