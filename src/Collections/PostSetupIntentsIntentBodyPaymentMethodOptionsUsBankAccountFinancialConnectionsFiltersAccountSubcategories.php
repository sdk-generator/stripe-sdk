<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\SetupIntents\ByIntent\Post\PaymentMethodOptions\UsBankAccount\FinancialConnections\FiltersAccountSubcategories;
use \TypedArray\TypedMap;

final class PostSetupIntentsIntentBodyPaymentMethodOptionsUsBankAccountFinancialConnectionsFiltersAccountSubcategories extends TypedMap
{
    protected FiltersAccountSubcategories $type;
}
