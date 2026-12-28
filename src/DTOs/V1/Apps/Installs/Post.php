<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Apps\Installs;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\V1\Apps\Installs\PostChannel;

final class Post extends DTO
{
    #[Required, Length(max: 5000)]
    public string $app;

    public PostChannel $channel;

    #[Length(max: 5000)]
    public string $code_challenge;

    #[Length(max: 5000)]
    public string $code_challenge_method;

    public StringMap $expand;
}
