<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostInvoicesInvoiceBodyShippingDetailsOption1 extends DTO
{
    #[Required]
    public PostInvoicesInvoiceBodyShippingDetailsOption1Address $address;

    #[Required, Length(max: 5000)]
    public string $name;

    public string $phone;
}
