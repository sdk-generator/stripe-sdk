<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;

final class IssuingTransactionFleetData extends DTO
{
    public ?IssuingTransactionFleetCardholderPromptData $cardholder_prompt_data;

    #[Length(max: 5000), NullableField]
    public ?string $purchase_type;

    public ?IssuingTransactionFleetReportedBreakdown $reported_breakdown;

    #[Length(max: 5000), NullableField]
    public ?string $service_type;
}
