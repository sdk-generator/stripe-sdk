<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentLinksResourceTaxIdCollectionRequired;

final class PaymentLinksResourceTaxIdCollection extends DTO
{
    #[Required]
    public bool $enabled;

    #[Required]
    public PaymentLinksResourceTaxIdCollectionRequired $required;
}
