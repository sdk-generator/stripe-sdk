<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Tax\Settings\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Tax\Settings\Post\HeadOffice\Address;

final class HeadOffice extends DTO
{
    #[Required]
    public Address $address;
}
