<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type59;

final class PostBillingPortalSessionsBodyFlowData extends DTO
{
    public PostBillingPortalSessionsBodyFlowDataAfterCompletion $after_completion;

    public PostBillingPortalSessionsBodyFlowDataSubscriptionCancel $subscription_cancel;

    public PostBillingPortalSessionsBodyFlowDataSubscriptionUpdate $subscription_update;

    public PostBillingPortalSessionsBodyFlowDataSubscriptionUpdateConfirm $subscription_update_confirm;

    #[Required]
    public Type59 $type;
}
