<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Issuing;

use \StripeSDK\DTOs\Issuing\Cardholder;
use \TypedArray\TypedCollection;

final class CardholderArray extends TypedCollection
{
    protected Cardholder $type;
}
