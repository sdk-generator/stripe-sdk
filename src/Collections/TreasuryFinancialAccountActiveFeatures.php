<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Treasury\FinancialAccountActiveFeatures;
use \TypedArray\TypedCollection;

final class TreasuryFinancialAccountActiveFeatures extends TypedCollection
{
    protected FinancialAccountActiveFeatures $type;
}
