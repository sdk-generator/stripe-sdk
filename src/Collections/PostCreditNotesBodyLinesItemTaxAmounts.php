<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\CreditNotes\Post\Lines\Item\TaxAmounts\Item;
use \TypedArray\TypedCollection;

final class PostCreditNotesBodyLinesItemTaxAmounts extends TypedCollection
{
    protected Item $type;
}
