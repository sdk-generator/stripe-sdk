<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Company extends DTO
{
    #[Length(max: 5000)]
    public string $tax_id;
}
