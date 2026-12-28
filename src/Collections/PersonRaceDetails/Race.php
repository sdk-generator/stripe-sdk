<?php
declare(strict_types=1);

namespace StripeSDK\Collections\PersonRaceDetails;

use \StripeSDK\Enums\PersonRaceDetailsRace;
use \TypedArray\TypedCollection;

final class Race extends TypedCollection
{
    protected PersonRaceDetailsRace $type;
}
