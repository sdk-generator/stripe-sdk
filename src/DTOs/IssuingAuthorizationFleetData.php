<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PurchaseType, ServiceType};

final class IssuingAuthorizationFleetData extends DTO
{
    public ?IssuingAuthorizationFleetCardholderPromptData $cardholder_prompt_data;

    public ?PurchaseType $purchase_type;

    public ?IssuingAuthorizationFleetReportedBreakdown $reported_breakdown;

    public ?ServiceType $service_type;
}
