<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Climate\Orders\ByOrder\Post\Beneficiary;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class Option1 extends DTO
{
    #[Required]
    public string $public_name;
}
