<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\CreditNotes\Preview\Lines\Get\Query\Lines\Item;

use \StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query\Lines\Item\TaxAmounts\Item;
use \TypedArray\TypedCollection;

final class TaxAmounts extends TypedCollection
{
    protected Item $type;
}
