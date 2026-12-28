<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\SetupAttempt;
use \TypedArray\TypedCollection;

final class SetupAttemptArray extends TypedCollection
{
    protected SetupAttempt $type;
}
