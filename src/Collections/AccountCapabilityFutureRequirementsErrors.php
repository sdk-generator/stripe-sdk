<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\AccountRequirementsError;
use \TypedArray\TypedCollection;

final class AccountCapabilityFutureRequirementsErrors extends TypedCollection
{
    protected AccountRequirementsError $type;
}
