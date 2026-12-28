<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\SourceTransaction;
use \TypedArray\TypedCollection;

final class SourceTransactionArray extends TypedCollection
{
    protected SourceTransaction $type;
}
