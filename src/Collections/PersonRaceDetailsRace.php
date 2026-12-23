<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\PersonRaceDetailsRaceItem;
use \TypedArray\TypedCollection;

final class PersonRaceDetailsRace extends TypedCollection
{
    protected PersonRaceDetailsRaceItem $type;
}
