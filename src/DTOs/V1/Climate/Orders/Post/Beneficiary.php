<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Climate\Orders\Post;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class Beneficiary extends DTO
{
    #[Required, Length(max: 5000)]
    public string $public_name;
}
