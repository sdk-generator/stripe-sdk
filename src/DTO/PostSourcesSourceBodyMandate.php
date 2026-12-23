<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{Interval6, NotificationMethod};

final class PostSourcesSourceBodyMandate extends DTO
{
    public PostSourcesSourceBodyMandateAcceptance $acceptance;

    public int|string $amount;

    public string $currency;

    #[Length(max: 5000)]
    public Interval6 $interval;

    #[Length(max: 5000)]
    public NotificationMethod $notification_method;
}
