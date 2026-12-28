<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\SetupIntents\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class SingleUse extends DTO
{
    #[Required]
    public int $amount;

    #[Required]
    public string $currency;
}
