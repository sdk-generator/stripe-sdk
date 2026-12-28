<?php
declare(strict_types=1);

namespace StripeSDK\Path\V1\Sources\BySource\MandateNotifications;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\UriParams;

final class ByMandateNotification extends UriParams
{
    #[Length(max: 5000)]
    public string $mandate_notification;

    #[Length(max: 5000)]
    public string $source;
}
