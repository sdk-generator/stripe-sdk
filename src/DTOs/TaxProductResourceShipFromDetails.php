<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class TaxProductResourceShipFromDetails extends DTO
{
    #[Required]
    public TaxProductResourcePostalAddress $address;
}
