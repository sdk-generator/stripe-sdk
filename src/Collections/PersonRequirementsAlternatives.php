<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\AccountRequirementsAlternative;
use \TypedArray\TypedCollection;

final class PersonRequirementsAlternatives extends TypedCollection
{
    protected AccountRequirementsAlternative $type;
}
