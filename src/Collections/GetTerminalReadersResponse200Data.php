<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TerminalReader;
use \TypedArray\TypedCollection;

final class GetTerminalReadersResponse200Data extends TypedCollection
{
    protected TerminalReader $type;
}
