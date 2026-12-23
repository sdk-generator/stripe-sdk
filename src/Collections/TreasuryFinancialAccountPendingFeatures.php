<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Treasury\FinancialAccountPendingFeatures;
use \TypedArray\TypedCollection;

final class TreasuryFinancialAccountPendingFeatures extends TypedCollection
{
    protected FinancialAccountPendingFeatures $type;
}
