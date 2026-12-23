<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\Quote;
use \TypedArray\TypedCollection;

final class GetQuotesResponse200Data extends TypedCollection
{
    protected Quote $type;
}
