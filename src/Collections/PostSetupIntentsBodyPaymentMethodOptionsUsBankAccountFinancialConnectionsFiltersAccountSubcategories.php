<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\AccountType;
use \TypedArray\TypedMap;

final class PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsFiltersAccountSubcategories extends TypedMap
{
    protected AccountType $type;
}
