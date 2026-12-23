<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsReceipt;

final class PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetails extends DTO
{
    public PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFleet $fleet;

    public PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFlight $flight;

    public PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsFuel $fuel;

    public PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsLodging $lodging;

    public PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsReceipt $receipt;

    #[Length(max: 5000)]
    public string $reference;
}
