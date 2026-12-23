<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\AccountRequirementsAlternative;
use \TypedArray\TypedCollection;

final class AccountCapabilityFutureRequirementsAlternatives extends TypedCollection
{
    protected AccountRequirementsAlternative $type;
}
