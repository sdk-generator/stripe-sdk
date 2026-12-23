<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\DTOs\InsightsResourcesPaymentEvaluationEvent;
use \TypedArray\TypedCollection;

final class RadarPaymentEvaluationEvents extends TypedCollection
{
    protected InsightsResourcesPaymentEvaluationEvent $type;
}
