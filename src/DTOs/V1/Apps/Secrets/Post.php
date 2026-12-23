<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Apps\Secrets;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Apps\Secrets\Post\Scope;

final class Post extends DTO
{
    public StringMap $expand;

    public int $expires_at;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Required, Length(max: 5000)]
    public string $payload;

    #[Required]
    public Scope $scope;
}
