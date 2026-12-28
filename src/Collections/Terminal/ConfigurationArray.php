<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Terminal;

use \StripeSDK\DTOs\Terminal\Configuration;
use \TypedArray\TypedCollection;

final class ConfigurationArray extends TypedCollection
{
    protected Configuration $type;
}
