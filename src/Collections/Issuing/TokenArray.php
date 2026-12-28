<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Issuing;

use \StripeSDK\DTOs\Issuing\Token;
use \TypedArray\TypedCollection;

final class TokenArray extends TypedCollection
{
    protected Token $type;
}
