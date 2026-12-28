<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Tax;

use \StripeSDK\DTOs\Tax\TransactionLineItem;
use \TypedArray\TypedCollection;

final class TransactionLineItemArray extends TypedCollection
{
    protected TransactionLineItem $type;
}
