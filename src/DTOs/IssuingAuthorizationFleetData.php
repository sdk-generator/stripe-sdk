<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{IssuingAuthorizationFleetDataPurchaseType, IssuingAuthorizationFleetDataServiceType};

final class IssuingAuthorizationFleetData extends DTO
{
    public ?IssuingAuthorizationFleetCardholderPromptData $cardholder_prompt_data;

    public ?IssuingAuthorizationFleetDataPurchaseType $purchase_type;

    public ?IssuingAuthorizationFleetReportedBreakdown $reported_breakdown;

    public ?IssuingAuthorizationFleetDataServiceType $service_type;
}
