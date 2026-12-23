<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \stdClass;
use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type59;

final class PortalFlowsFlow extends DTO
{
    #[Required]
    public PortalFlowsFlowAfterCompletion $after_completion;

    public ?stdClass $customer_update;

    public ?PortalFlowsFlowSubscriptionCancel $subscription_cancel;

    public ?PortalFlowsFlowSubscriptionUpdate $subscription_update;

    public ?PortalFlowsFlowSubscriptionUpdateConfirm $subscription_update_confirm;

    #[Required]
    public Type59 $type;
}
