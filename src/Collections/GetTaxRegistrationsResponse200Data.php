<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Tax\Registration;
use \TypedArray\TypedCollection;

final class GetTaxRegistrationsResponse200Data extends TypedCollection
{
    protected Registration $type;
}
