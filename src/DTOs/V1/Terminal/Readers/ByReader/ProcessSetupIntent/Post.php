<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Terminal\Readers\ByReader\ProcessSetupIntent;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Terminal\Readers\ByReader\ProcessSetupIntent\Post\ProcessConfig;
use \StripeSDK\Enums\V1\Terminal\Readers\ByReader\ProcessSetupIntent\PostAllowRedisplay;

final class Post extends DTO
{
    #[Required]
    public PostAllowRedisplay $allow_redisplay;

    public StringMap $expand;

    public ProcessConfig $process_config;

    #[Required, Length(max: 5000)]
    public string $setup_intent;
}
