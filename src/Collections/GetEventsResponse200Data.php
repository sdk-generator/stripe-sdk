<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\Event;
use \TypedArray\TypedCollection;

final class GetEventsResponse200Data extends TypedCollection
{
    protected Event $type;
}
