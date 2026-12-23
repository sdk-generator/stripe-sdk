<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostIssuingCardholdersCardholderBodyCompany extends DTO
{
    #[Length(max: 5000)]
    public string $tax_id;
}
