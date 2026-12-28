<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\CreditNoteLineItem;
use \TypedArray\TypedCollection;

final class CreditNoteLineItemArray extends TypedCollection
{
    protected CreditNoteLineItem $type;
}
