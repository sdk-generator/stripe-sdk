<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Treasury;

use \StripeSDK\DTOs\Treasury\ReceivedCredit;
use \TypedArray\TypedCollection;

final class ReceivedCreditArray extends TypedCollection
{
    protected ReceivedCredit $type;
}
