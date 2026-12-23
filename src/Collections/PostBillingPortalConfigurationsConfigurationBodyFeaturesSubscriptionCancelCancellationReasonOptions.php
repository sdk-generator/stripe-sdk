<?php
declare(strict_types=1);

namespace StripeSDK\Collections;

use \StripeSDK\Enums\V1\BillingPortal\Configurations\ByConfiguration\Post\Features\SubscriptionCancel\CancellationReason\Options;
use \TypedArray\TypedMap;

final class PostBillingPortalConfigurationsConfigurationBodyFeaturesSubscriptionCancelCancellationReasonOptions extends TypedMap
{
    protected Options $type;
}
