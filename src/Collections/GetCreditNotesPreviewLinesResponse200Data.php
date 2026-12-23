<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\CreditNoteLineItem;
use \TypedArray\TypedCollection;

final class GetCreditNotesPreviewLinesResponse200Data extends TypedCollection
{
    protected CreditNoteLineItem $type;
}
