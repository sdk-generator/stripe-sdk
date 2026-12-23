<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTO\RadarEarlyFraudWarning;
use \TypedArray\TypedCollection;

final class GetRadarEarlyFraudWarningsResponse200Data extends TypedCollection
{
    protected RadarEarlyFraudWarning $type;
}
