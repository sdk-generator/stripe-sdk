<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Quote;
use \TypedArray\TypedCollection;

final class GetQuotesResponse200Data extends TypedCollection
{
    protected Quote $type;
}
