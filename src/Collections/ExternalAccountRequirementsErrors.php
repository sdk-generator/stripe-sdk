<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\AccountRequirementsError;
use \TypedArray\TypedCollection;

final class ExternalAccountRequirementsErrors extends TypedCollection
{
    protected AccountRequirementsError $type;
}
