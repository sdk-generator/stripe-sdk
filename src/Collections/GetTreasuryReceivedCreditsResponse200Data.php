<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Treasury\ReceivedCredit;
use \TypedArray\TypedCollection;

final class GetTreasuryReceivedCreditsResponse200Data extends TypedCollection
{
    protected ReceivedCredit $type;
}
