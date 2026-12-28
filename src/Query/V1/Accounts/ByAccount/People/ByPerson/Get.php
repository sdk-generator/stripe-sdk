<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Accounts\ByAccount\People\ByPerson;

use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class Get extends QueryParams
{
    public StringMap $expand;
}
