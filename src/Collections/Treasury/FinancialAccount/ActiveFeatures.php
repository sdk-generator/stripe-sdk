<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Treasury\FinancialAccount;

use \StripeSDK\Enums\FinancialAccountActiveFeatures;
use \TypedArray\TypedCollection;

final class ActiveFeatures extends TypedCollection
{
    protected FinancialAccountActiveFeatures $type;
}
