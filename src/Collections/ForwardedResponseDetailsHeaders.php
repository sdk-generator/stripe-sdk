<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\ForwardedRequestHeader;
use \TypedArray\TypedCollection;

final class ForwardedResponseDetailsHeaders extends TypedCollection
{
    protected ForwardedRequestHeader $type;
}
