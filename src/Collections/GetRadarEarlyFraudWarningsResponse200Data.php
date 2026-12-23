<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\Radar\EarlyFraudWarning;
use \TypedArray\TypedCollection;

final class GetRadarEarlyFraudWarningsResponse200Data extends TypedCollection
{
    protected EarlyFraudWarning $type;
}
