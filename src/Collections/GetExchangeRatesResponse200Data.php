<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\ExchangeRate;
use \TypedArray\TypedCollection;

final class GetExchangeRatesResponse200Data extends TypedCollection
{
    protected ExchangeRate $type;
}
