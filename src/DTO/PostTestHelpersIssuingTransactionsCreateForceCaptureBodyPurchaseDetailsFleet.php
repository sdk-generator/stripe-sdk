<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{PurchaseType, ServiceType};

final class PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFleet extends DTO
{
    public PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFleetCardholderPromptData $cardholder_prompt_data;

    #[Length(max: 5000)]
    public PurchaseType $purchase_type;

    public PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFleetReportedBreakdown $reported_breakdown;

    #[Length(max: 5000)]
    public ServiceType $service_type;
}
