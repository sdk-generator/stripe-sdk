<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Person;
use \TypedArray\TypedCollection;

final class PersonArray extends TypedCollection
{
    protected Person $type;
}
