<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Forwarding;

use \StripeSDK\DTOs\Forwarding\Request;
use \TypedArray\TypedCollection;

final class RequestArray extends TypedCollection
{
    protected Request $type;
}
