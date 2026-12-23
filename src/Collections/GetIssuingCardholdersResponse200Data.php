<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\IssuingCardholder;
use \TypedArray\TypedCollection;

final class GetIssuingCardholdersResponse200Data extends TypedCollection
{
    protected IssuingCardholder $type;
}
