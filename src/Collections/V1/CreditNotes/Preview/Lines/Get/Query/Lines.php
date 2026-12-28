<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\CreditNotes\Preview\Lines\Get\Query;

use \StripeSDK\DTOs\V1\CreditNotes\Preview\Lines\Get\Query\Lines\Item;
use \TypedArray\TypedCollection;

final class Lines extends TypedCollection
{
    protected Item $type;
}
