<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TerminalConfiguration;
use \TypedArray\TypedCollection;

final class GetTerminalConfigurationsResponse200Data extends TypedCollection
{
    protected TerminalConfiguration $type;
}
