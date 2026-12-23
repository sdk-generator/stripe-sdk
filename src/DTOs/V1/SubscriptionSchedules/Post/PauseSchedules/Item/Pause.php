<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedules\Item;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedules\Item\Pause\{PauseAt, Settings};

final class Pause extends DTO
{
    #[Required]
    public PauseAt $pause_at;

    public Settings $settings;
}
