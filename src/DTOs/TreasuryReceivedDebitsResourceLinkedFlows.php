<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class TreasuryReceivedDebitsResourceLinkedFlows extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $debit_reversal;

    #[Length(max: 5000), NullableField]
    public ?string $inbound_transfer;

    #[Length(max: 5000), NullableField]
    public ?string $issuing_authorization;

    #[Length(max: 5000), NullableField]
    public ?string $issuing_transaction;

    #[Length(max: 5000), NullableField]
    public ?string $payout;

    #[Length(max: 5000), NullableField]
    public ?string $topup;
}
