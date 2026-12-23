<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\ProductCatalogTrialOffer;
use \TypedArray\TypedCollection;

final class GetProductCatalogTrialOffersResponse200Data extends TypedCollection
{
    protected ProductCatalogTrialOffer $type;
}
