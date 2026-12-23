<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostAccountsAccountBodySettingsPaypayPaymentsSiteRestricted extends DTO
{
    #[Length(max: 5000)]
    public string $payment_flow_file;
}
