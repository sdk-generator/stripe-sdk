<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Treasury\CreditReversals\ByCreditReversal;

use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class Get extends QueryParams
{
    public StringMap $expand;
}
