<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\BySource\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Sources\BySource\Post\Mandate\Acceptance;
use \StripeSDK\Enums\{Interval6, NotificationMethod};

final class Mandate extends DTO
{
    public Acceptance $acceptance;

    public int|string $amount;

    public string $currency;

    #[Length(max: 5000)]
    public Interval6 $interval;

    #[Length(max: 5000)]
    public NotificationMethod $notification_method;
}
