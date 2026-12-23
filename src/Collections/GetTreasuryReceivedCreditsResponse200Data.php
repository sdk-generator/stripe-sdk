<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\TreasuryReceivedCredit;
use \TypedArray\TypedCollection;

final class GetTreasuryReceivedCreditsResponse200Data extends TypedCollection
{
    protected TreasuryReceivedCredit $type;
}
