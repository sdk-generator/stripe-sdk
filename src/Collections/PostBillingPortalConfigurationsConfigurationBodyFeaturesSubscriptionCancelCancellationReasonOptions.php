<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\Feedback;
use \TypedArray\TypedMap;

final class PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionCancelCancellationReasonOptions extends TypedMap
{
    protected Feedback $type;
}
