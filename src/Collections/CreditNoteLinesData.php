<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\CreditNoteLineItem;
use \TypedArray\TypedCollection;

final class CreditNoteLinesData extends TypedCollection
{
    protected CreditNoteLineItem $type;
}
