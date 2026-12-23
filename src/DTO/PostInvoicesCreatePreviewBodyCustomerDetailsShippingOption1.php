<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;

final class PostInvoicesCreatePreviewBodyCustomerDetailsShippingOption1 extends DTO
{
    #[Required]
    public PostInvoicesCreatePreviewBodyCustomerDetailsShippingOption1Address $address;

    #[Required, Length(max: 5000)]
    public string $name;

    #[Length(max: 5000)]
    public string $phone;
}
