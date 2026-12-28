<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Treasury\FinancialAccount;

use \StripeSDK\Enums\FinancialAccountPendingFeatures;
use \TypedArray\TypedCollection;

final class PendingFeatures extends TypedCollection
{
    protected FinancialAccountPendingFeatures $type;
}
