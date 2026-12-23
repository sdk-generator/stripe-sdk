<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\IssuingToken;
use \TypedArray\TypedCollection;

final class GetIssuingTokensResponse200Data extends TypedCollection
{
    protected IssuingToken $type;
}
