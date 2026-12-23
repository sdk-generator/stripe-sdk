<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query\Refunds\Item;
use \TypedArray\TypedCollection;

final class GetCreditNotesPreviewLinesQueryRefunds extends TypedCollection
{
    protected Item $type;
}
