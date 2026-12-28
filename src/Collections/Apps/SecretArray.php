<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Apps;

use \StripeSDK\DTOs\Apps\Secret;
use \TypedArray\TypedCollection;

final class SecretArray extends TypedCollection
{
    protected Secret $type;
}
