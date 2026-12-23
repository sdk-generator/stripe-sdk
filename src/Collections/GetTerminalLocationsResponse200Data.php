<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TerminalLocation;
use \TypedArray\TypedCollection;

final class GetTerminalLocationsResponse200Data extends TypedCollection
{
    protected TerminalLocation $type;
}
