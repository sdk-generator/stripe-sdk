<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\PaymentLinksResourceTaxIdCollectionRequired;

final class TaxIdCollection extends DTO
{
    #[Required]
    public bool $enabled;

    public PaymentLinksResourceTaxIdCollectionRequired $required;
}
