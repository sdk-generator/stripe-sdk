<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Event;
use \TypedArray\TypedCollection;

final class EventArray extends TypedCollection
{
    protected Event $type;
}
