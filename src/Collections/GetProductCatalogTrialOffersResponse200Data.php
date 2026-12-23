<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\ProductCatalog\TrialOffer;
use \TypedArray\TypedCollection;

final class GetProductCatalogTrialOffersResponse200Data extends TypedCollection
{
    protected TrialOffer $type;
}
