<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\CreditNotesPretaxCreditAmount;
use \TypedArray\TypedCollection;

final class CreditNoteLineItemPretaxCreditAmounts extends TypedCollection
{
    protected CreditNotesPretaxCreditAmount $type;
}
