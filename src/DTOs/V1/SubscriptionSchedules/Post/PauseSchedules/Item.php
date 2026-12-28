<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedules;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\SubscriptionSchedules\Post\PauseSchedules\Item\{Pause, Resume};

final class Item extends DTO
{
    #[Length(max: 40)]
    public string $key;

    public Pause $pause;

    public Resume $resume;
}
