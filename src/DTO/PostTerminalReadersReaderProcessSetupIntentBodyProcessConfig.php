<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostTerminalReadersReaderProcessSetupIntentBodyProcessConfig extends DTO
{
    public bool $enable_customer_cancellation;
}
