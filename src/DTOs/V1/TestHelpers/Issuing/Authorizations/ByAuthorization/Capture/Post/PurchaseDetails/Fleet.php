<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\Fleet\{
    CardholderPromptData, ReportedBreakdown
};
use \StripeSDK\Enums\V1\TestHelpers\Issuing\Authorizations\ByAuthorization\Capture\Post\PurchaseDetails\{
    FleetPurchaseType, FleetServiceType
};

final class Fleet extends DTO
{
    public CardholderPromptData $cardholder_prompt_data;

    #[Length(max: 5000)]
    public FleetPurchaseType $purchase_type;

    public ReportedBreakdown $reported_breakdown;

    #[Length(max: 5000)]
    public FleetServiceType $service_type;
}
