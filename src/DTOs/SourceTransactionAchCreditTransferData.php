<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class SourceTransactionAchCreditTransferData extends DTO
{
    #[Length(max: 5000)]
    public string $customer_data;

    #[Length(max: 5000)]
    public string $fingerprint;

    #[Length(max: 5000)]
    public string $last4;

    #[Length(max: 5000)]
    public string $routing_number;
}
