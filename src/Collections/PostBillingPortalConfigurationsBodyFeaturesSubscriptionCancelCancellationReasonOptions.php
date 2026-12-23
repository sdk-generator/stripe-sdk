<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\BillingPortal\Configurations\Post\Features\SubscriptionCancel\CancellationReason\Options;
use \TypedArray\TypedMap;

final class PostBillingPortalConfigurationsBodyFeaturesSubscriptionCancelCancellationReasonOptions extends TypedMap
{
    protected Options $type;
}
