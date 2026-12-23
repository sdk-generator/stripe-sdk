<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cards\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Pin extends DTO
{
    #[Length(max: 5000)]
    public string $encrypted_number;
}
