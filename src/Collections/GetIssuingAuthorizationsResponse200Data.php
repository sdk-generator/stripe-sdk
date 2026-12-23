<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\IssuingAuthorization;
use \TypedArray\TypedCollection;

final class GetIssuingAuthorizationsResponse200Data extends TypedCollection
{
    protected IssuingAuthorization $type;
}
