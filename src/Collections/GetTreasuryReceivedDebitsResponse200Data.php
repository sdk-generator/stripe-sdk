<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Treasury\ReceivedDebit;
use \TypedArray\TypedCollection;

final class GetTreasuryReceivedDebitsResponse200Data extends TypedCollection
{
    protected ReceivedDebit $type;
}
