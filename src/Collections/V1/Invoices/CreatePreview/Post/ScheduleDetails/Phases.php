<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\Invoices\CreatePreview\Post\ScheduleDetails;

use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item;
use \TypedArray\TypedCollection;

final class Phases extends TypedCollection
{
    protected Item $type;
}
