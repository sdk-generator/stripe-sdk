<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Treasury;

use \StripeSDK\DTOs\Treasury\ReceivedDebit;
use \TypedArray\TypedCollection;

final class ReceivedDebitArray extends TypedCollection
{
    protected ReceivedDebit $type;
}
