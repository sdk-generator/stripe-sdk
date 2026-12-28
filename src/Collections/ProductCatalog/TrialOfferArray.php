<?php
declare(strict_types=1);

namespace StripeSDK\Collections\ProductCatalog;

use \StripeSDK\DTOs\ProductCatalog\TrialOffer;
use \TypedArray\TypedCollection;

final class TrialOfferArray extends TypedCollection
{
    protected TrialOffer $type;
}
