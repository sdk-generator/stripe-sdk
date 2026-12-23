<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query\Lines\Item\TaxAmounts\Item;
use \TypedArray\TypedCollection;

final class GetCreditNotesPreviewLinesQueryLinesItemTaxAmounts extends TypedCollection
{
    protected Item $type;
}
