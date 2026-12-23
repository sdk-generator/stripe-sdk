<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\LinkAccountSessions\Post\FiltersAccountSubcategories;
use \TypedArray\TypedMap;

final class PostLinkAccountSessionsBodyFiltersAccountSubcategories extends TypedMap
{
    protected FiltersAccountSubcategories $type;
}
