<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostAppsSecretsBody extends DTO
{
    public StringMap $expand;

    public int $expires_at;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Required, Length(max: 5000)]
    public string $payload;

    #[Required]
    public PostAppsSecretsBodyScope $scope;
}
