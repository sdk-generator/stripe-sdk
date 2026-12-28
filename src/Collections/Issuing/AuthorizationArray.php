<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Issuing;

use \StripeSDK\DTOs\Issuing\Authorization;
use \TypedArray\TypedCollection;

final class AuthorizationArray extends TypedCollection
{
    protected Authorization $type;
}
