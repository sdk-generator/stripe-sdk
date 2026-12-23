<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PendingFeatures;
use \TypedArray\TypedCollection;

final class TreasuryFinancialAccountPendingFeatures extends TypedCollection
{
    protected PendingFeatures $type;
}
