<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\BankConnectionsResourceLinkAccountSessionFiltersAccountSubcategoriesItem;
use \TypedArray\TypedMap;

final class PostLinkAccountSessionsBodyFiltersAccountSubcategories extends TypedMap
{
    protected BankConnectionsResourceLinkAccountSessionFiltersAccountSubcategoriesItem $type;
}
