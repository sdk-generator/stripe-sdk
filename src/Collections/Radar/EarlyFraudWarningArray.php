<?php
declare(strict_types=1);

namespace StripeSDK\Collections\Radar;

use \StripeSDK\DTOs\Radar\EarlyFraudWarning;
use \TypedArray\TypedCollection;

final class EarlyFraudWarningArray extends TypedCollection
{
    protected EarlyFraudWarning $type;
}
