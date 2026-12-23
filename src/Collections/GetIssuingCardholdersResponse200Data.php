<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Issuing\Cardholder;
use \TypedArray\TypedCollection;

final class GetIssuingCardholdersResponse200Data extends TypedCollection
{
    protected Cardholder $type;
}
