<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostSubscriptionSchedulesBodyPauseSchedulesItem;
use \TypedArray\TypedCollection;

final class PostSubscriptionSchedulesBodyPauseSchedules extends TypedCollection
{
    protected PostSubscriptionSchedulesBodyPauseSchedulesItem $type;
}
