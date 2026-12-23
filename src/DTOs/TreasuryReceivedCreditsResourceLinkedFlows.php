<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class TreasuryReceivedCreditsResourceLinkedFlows extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $credit_reversal;

    #[Length(max: 5000), NullableField]
    public ?string $issuing_authorization;

    #[Length(max: 5000), NullableField]
    public ?string $issuing_transaction;

    #[Length(max: 5000), NullableField]
    public ?string $source_flow;

    public ?TreasuryReceivedCreditsResourceSourceFlowsDetails $source_flow_details;

    #[Length(max: 5000), NullableField]
    public ?string $source_flow_type;
}
