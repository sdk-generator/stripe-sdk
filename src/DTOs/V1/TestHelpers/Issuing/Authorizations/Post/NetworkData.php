<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class NetworkData extends DTO
{
    #[Length(max: 5000)]
    public string $acquiring_institution_id;
}
