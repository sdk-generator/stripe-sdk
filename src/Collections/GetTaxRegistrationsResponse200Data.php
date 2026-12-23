<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TaxRegistration;
use \TypedArray\TypedCollection;

final class GetTaxRegistrationsResponse200Data extends TypedCollection
{
    protected TaxRegistration $type;
}
