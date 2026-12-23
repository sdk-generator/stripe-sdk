<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\AllowRedisplay;

final class PostTerminalReadersReaderProcessSetupIntentBody extends DTO
{
    #[Required]
    public AllowRedisplay $allow_redisplay;

    public StringMap $expand;

    public PostTerminalReadersReaderProcessSetupIntentBodyProcessConfig $process_config;

    #[Required, Length(max: 5000)]
    public string $setup_intent;
}
