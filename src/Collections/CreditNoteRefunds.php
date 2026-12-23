<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\CreditNoteRefund;
use \TypedArray\TypedCollection;

final class CreditNoteRefunds extends TypedCollection
{
    protected CreditNoteRefund $type;
}
