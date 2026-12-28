<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class IssuingCardholderCompany extends DTO
{
    #[Required]
    public bool $tax_id_provided;
}
