<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostSubscriptionsBodyTrialSettings extends DTO
{
    #[Required]
    public PostSubscriptionsBodyTrialSettingsEndBehavior $end_behavior;
}
