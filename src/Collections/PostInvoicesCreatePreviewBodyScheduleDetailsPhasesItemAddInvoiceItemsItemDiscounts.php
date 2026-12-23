<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Invoices\CreatePreview\Post\ScheduleDetails\Phases\Item\AddInvoiceItems\Item\Discounts\Item;
use \TypedArray\TypedCollection;

final class PostInvoicesCreatePreviewBodyScheduleDetailsPhasesItemAddInvoiceItemsItemDiscounts extends TypedCollection
{
    protected Item $type;
}
