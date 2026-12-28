<?php
declare(strict_types=1);

namespace StripeSDK\Collections\V1\CreditNotes\Preview\Get\Query;

use \StripeSDK\DTOs\V1\CreditNotes\Preview\Get\Query\Refunds\Item;
use \TypedArray\TypedCollection;

final class Refunds extends TypedCollection
{
    protected Item $type;
}
