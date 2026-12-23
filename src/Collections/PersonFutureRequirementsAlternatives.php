<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\AccountRequirementsAlternative;
use \TypedArray\TypedCollection;

final class PersonFutureRequirementsAlternatives extends TypedCollection
{
    protected AccountRequirementsAlternative $type;
}
