<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class SourceTransactionSepaCreditTransferData extends DTO
{
    #[Length(max: 5000)]
    public string $reference;

    #[Length(max: 5000)]
    public string $sender_iban;

    #[Length(max: 5000)]
    public string $sender_name;
}
