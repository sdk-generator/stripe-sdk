<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostInvoicesCreatePreviewBodyCustomerDetailsTax extends DTO
{
    public string $ip_address;
}
