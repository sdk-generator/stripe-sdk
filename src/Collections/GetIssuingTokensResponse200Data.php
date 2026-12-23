<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Issuing\Token;
use \TypedArray\TypedCollection;

final class GetIssuingTokensResponse200Data extends TypedCollection
{
    protected Token $type;
}
