<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query\Lines\Item;
use \TypedArray\TypedCollection;

final class GetCreditNotesPreviewLinesQueryLines extends TypedCollection
{
    protected Item $type;
}
