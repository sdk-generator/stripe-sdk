<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Race;
use \TypedArray\TypedCollection;

final class PersonRaceDetailsRace extends TypedCollection
{
    protected Race $type;
}
