<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\AccountRequirementsAlternative;
use \TypedArray\TypedCollection;

final class AccountFutureRequirementsAlternatives extends TypedCollection
{
    protected AccountRequirementsAlternative $type;
}
