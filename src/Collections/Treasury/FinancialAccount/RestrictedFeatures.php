<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Treasury\FinancialAccount;

use \StripeSDK\Enums\FinancialAccountRestrictedFeatures;
use \TypedArray\TypedCollection;

final class RestrictedFeatures extends TypedCollection
{
    protected FinancialAccountRestrictedFeatures $type;
}
