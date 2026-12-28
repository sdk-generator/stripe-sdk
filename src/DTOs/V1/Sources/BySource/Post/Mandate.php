<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Sources\BySource\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Sources\BySource\Post\Mandate\Acceptance;
use \StripeSDK\Enums\V1\Sources\BySource\Post\{MandateInterval, MandateNotificationMethod};

final class Mandate extends DTO
{
    public Acceptance $acceptance;

    public int|string $amount;

    public string $currency;

    #[Length(max: 5000)]
    public MandateInterval $interval;

    #[Length(max: 5000)]
    public MandateNotificationMethod $notification_method;
}
