<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections\FiltersAccountSubcategories;
use \TypedArray\TypedMap;

final class PostSetupIntentsBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsFiltersAccountSubcategories extends TypedMap
{
    protected FiltersAccountSubcategories $type;
}
