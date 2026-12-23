<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\CreditNotes\Preview\Get\Query\Lines\Item;
use \TypedArray\TypedCollection;

final class GetCreditNotesPreviewQueryLines extends TypedCollection
{
    protected Item $type;
}
