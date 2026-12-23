<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\CreditNotesPretaxCreditAmount;
use \TypedArray\TypedCollection;

final class CreditNotePretaxCreditAmounts extends TypedCollection
{
    protected CreditNotesPretaxCreditAmount $type;
}
