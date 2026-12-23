<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Terminal\Configuration;
use \TypedArray\TypedCollection;

final class GetTerminalConfigurationsResponse200Data extends TypedCollection
{
    protected Configuration $type;
}
