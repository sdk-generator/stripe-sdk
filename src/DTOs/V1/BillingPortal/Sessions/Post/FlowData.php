<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\BillingPortal\Sessions\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\BillingPortal\Sessions\Post\FlowData\{
    AfterCompletion, SubscriptionCancel, SubscriptionUpdate, SubscriptionUpdateConfirm
};
use \StripeSDK\Enums\V1\BillingPortal\Sessions\Post\FlowDataType;

final class FlowData extends DTO
{
    public AfterCompletion $after_completion;

    public SubscriptionCancel $subscription_cancel;

    public SubscriptionUpdate $subscription_update;

    public SubscriptionUpdateConfirm $subscription_update_confirm;

    #[Required]
    public FlowDataType $type;
}
