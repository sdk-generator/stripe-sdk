<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tokens\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Pii extends DTO
{
    #[Length(max: 5000)]
    public string $id_number;
}
