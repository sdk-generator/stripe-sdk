<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Tokens\Post\Person\UsCfpbData\EthnicityDetails;

use \StripeSDK\Enums\PersonEthnicityDetailsEthnicity;
use \TypedArray\TypedMap;

final class Ethnicity extends TypedMap
{
    protected PersonEthnicityDetailsEthnicity $type;
}
