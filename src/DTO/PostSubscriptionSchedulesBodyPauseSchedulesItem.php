<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostSubscriptionSchedulesBodyPauseSchedulesItem extends DTO
{
    #[Length(max: 40)]
    public string $key;

    public PostSubscriptionSchedulesBodyPauseSchedulesItemPause $pause;

    public PostSubscriptionSchedulesBodyPauseSchedulesItemResume $resume;
}
