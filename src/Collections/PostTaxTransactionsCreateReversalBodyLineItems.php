<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\V1\Tax\Transactions\CreateReversal\Post\LineItems\Item;
use \TypedArray\TypedCollection;

final class PostTaxTransactionsCreateReversalBodyLineItems extends TypedCollection
{
    protected Item $type;
}
