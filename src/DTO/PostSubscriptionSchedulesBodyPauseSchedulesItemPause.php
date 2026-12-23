<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostSubscriptionSchedulesBodyPauseSchedulesItemPause extends DTO
{
    #[Required]
    public PostSubscriptionSchedulesBodyPauseSchedulesItemPausePauseAt $pause_at;

    public PostSubscriptionSchedulesBodyPauseSchedulesItemPauseSettings $settings;
}
