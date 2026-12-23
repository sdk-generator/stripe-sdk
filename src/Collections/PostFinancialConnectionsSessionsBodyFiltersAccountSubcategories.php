<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\FinancialConnections\Sessions\Post\FiltersAccountSubcategories;
use \TypedArray\TypedMap;

final class PostFinancialConnectionsSessionsBodyFiltersAccountSubcategories extends TypedMap
{
    protected FiltersAccountSubcategories $type;
}
