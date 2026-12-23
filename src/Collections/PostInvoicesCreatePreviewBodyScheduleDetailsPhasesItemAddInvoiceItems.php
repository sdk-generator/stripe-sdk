<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item\AddInvoiceItems\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesCreatePreviewBodyScheduleDetailsPhasesItemAddInvoiceItems extends TypedCollection
{
    protected Item $type;
}
