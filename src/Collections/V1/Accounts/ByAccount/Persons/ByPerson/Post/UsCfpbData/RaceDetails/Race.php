<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Accounts\ByAccount\Persons\ByPerson\Post\UsCfpbData\RaceDetails;

use \StripeSDK\Enums\PersonRaceDetailsRace;
use \TypedArray\TypedMap;

final class Race extends TypedMap
{
    protected PersonRaceDetailsRace $type;
}
