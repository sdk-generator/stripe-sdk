<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cards\Post\Shipping;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Customs extends DTO
{
    #[Length(max: 5000)]
    public string $eori_number;
}
