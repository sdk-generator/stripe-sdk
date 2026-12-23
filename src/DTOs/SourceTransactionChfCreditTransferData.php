<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class SourceTransactionChfCreditTransferData extends DTO
{
    #[Length(max: 5000)]
    public string $reference;

    #[Length(max: 5000)]
    public string $sender_address_country;

    #[Length(max: 5000)]
    public string $sender_address_line1;

    #[Length(max: 5000)]
    public string $sender_iban;

    #[Length(max: 5000)]
    public string $sender_name;
}
