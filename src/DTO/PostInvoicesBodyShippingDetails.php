<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostInvoicesBodyShippingDetails extends DTO
{
    #[Required]
    public PostInvoicesBodyShippingDetailsAddress $address;

    #[Required, Length(max: 5000)]
    public string $name;

    public string $phone;
}
