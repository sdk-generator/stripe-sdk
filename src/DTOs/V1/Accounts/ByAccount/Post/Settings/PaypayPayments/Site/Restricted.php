<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\ByAccount\Post\Settings\PaypayPayments\Site;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class Restricted extends DTO
{
    #[Length(max: 5000)]
    public string $payment_flow_file;
}
