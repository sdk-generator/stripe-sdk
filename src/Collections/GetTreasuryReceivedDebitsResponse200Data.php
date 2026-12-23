<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TreasuryReceivedDebit;
use \TypedArray\TypedCollection;

final class GetTreasuryReceivedDebitsResponse200Data extends TypedCollection
{
    protected TreasuryReceivedDebit $type;
}
