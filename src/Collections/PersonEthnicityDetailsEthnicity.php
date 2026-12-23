<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Ethnicity;
use \TypedArray\TypedCollection;

final class PersonEthnicityDetailsEthnicity extends TypedCollection
{
    protected Ethnicity $type;
}
