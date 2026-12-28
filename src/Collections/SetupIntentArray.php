<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\SetupIntent;
use \TypedArray\TypedCollection;

final class SetupIntentArray extends TypedCollection
{
    protected SetupIntent $type;
}
