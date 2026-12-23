<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\TreasuryFinancialAccountActiveFeaturesItem;
use \TypedArray\TypedCollection;

final class TreasuryFinancialAccountPendingFeatures extends TypedCollection
{
    protected TreasuryFinancialAccountActiveFeaturesItem $type;
}
