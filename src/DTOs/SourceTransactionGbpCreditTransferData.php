<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class SourceTransactionGbpCreditTransferData extends DTO
{
    #[Length(max: 5000)]
    public string $fingerprint;

    #[Length(max: 5000)]
    public string $funding_method;

    #[Length(max: 5000)]
    public string $last4;

    #[Length(max: 5000)]
    public string $reference;

    #[Length(max: 5000)]
    public string $sender_account_number;

    #[Length(max: 5000)]
    public string $sender_name;

    #[Length(max: 5000)]
    public string $sender_sort_code;
}
