<?php
declare(strict_types=1);

namespace StripeSDK\Collections\PersonEthnicityDetails;

use \StripeSDK\Enums\PersonEthnicityDetailsEthnicity;
use \TypedArray\TypedCollection;

final class Ethnicity extends TypedCollection
{
    protected PersonEthnicityDetailsEthnicity $type;
}
