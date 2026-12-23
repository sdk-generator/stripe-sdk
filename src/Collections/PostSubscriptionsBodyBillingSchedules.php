<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\PostSubscriptionsBodyBillingSchedulesItem;
use \TypedArray\TypedCollection;

final class PostSubscriptionsBodyBillingSchedules extends TypedCollection
{
    protected PostSubscriptionsBodyBillingSchedulesItem $type;
}
