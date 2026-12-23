<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item\Items\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesCreatePreviewBodyScheduleDetailsPhasesItemItems extends TypedCollection
{
    protected Item $type;
}
