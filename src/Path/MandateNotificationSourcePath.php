<?php
declare(strict_types=1);

namespace StripeSDK\Path;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\UriParams;

final class MandateNotificationSourcePath extends UriParams
{
    #[Required, Length(max: 5000)]
    public string $mandate_notification;

    #[Required, Length(max: 5000)]
    public string $source;
}
