<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Tokens\ByToken;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\V1\Issuing\Tokens\ByToken\PostStatus;

final class Post extends DTO
{
    public StringMap $expand;

    #[Required]
    public PostStatus $status;
}
