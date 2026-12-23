<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostSubscriptionSchedulesBodyPhasesItem;
use \TypedArray\TypedCollection;

final class PostSubscriptionSchedulesBodyPhases extends TypedCollection
{
    protected PostSubscriptionSchedulesBodyPhasesItem $type;
}
