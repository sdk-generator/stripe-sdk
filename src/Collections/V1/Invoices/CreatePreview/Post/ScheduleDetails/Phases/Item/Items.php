<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item;

use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item\Items\Item;
use \TypedArray\TypedCollection;

final class Items extends TypedCollection
{
    protected Item $type;
}
