<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Apps\Secrets\Delete;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Apps\Secrets\Delete\Post\Scope;

final class Post extends DTO
{
    public StringMap $expand;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Required]
    public Scope $scope;
}
