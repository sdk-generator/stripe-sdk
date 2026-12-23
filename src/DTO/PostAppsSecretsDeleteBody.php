<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostAppsSecretsDeleteBody extends DTO
{
    public StringMap $expand;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Required]
    public PostAppsSecretsDeleteBodyScope $scope;
}
