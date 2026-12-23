<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class PostTaxCalculationsBodyShipFromDetails extends DTO
{
    #[Required]
    public PostTaxCalculationsBodyShipFromDetailsAddress $address;
}
