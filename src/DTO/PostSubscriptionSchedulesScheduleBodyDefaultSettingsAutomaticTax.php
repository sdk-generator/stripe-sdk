<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostSubscriptionSchedulesScheduleBodyDefaultSettingsAutomaticTax extends DTO
{
    #[Required]
    public bool $enabled;

    public PostSubscriptionSchedulesScheduleBodyDefaultSettingsAutomaticTaxLiability $liability;
}
