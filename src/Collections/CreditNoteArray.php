<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\CreditNote;
use \TypedArray\TypedCollection;

final class CreditNoteArray extends TypedCollection
{
    protected CreditNote $type;
}
