<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Issuing\Authorization;
use \TypedArray\TypedCollection;

final class GetIssuingAuthorizationsResponse200Data extends TypedCollection
{
    protected Authorization $type;
}
