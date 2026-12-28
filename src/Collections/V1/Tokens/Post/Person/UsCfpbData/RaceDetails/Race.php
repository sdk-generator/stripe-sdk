<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Tokens\Post\Person\UsCfpbData\RaceDetails;

use \StripeSDK\Enums\PersonRaceDetailsRace;
use \TypedArray\TypedMap;

final class Race extends TypedMap
{
    protected PersonRaceDetailsRace $type;
}
