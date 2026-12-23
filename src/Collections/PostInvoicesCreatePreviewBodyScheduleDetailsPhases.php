<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesCreatePreviewBodyScheduleDetailsPhases extends TypedCollection
{
    protected Item $type;
}
