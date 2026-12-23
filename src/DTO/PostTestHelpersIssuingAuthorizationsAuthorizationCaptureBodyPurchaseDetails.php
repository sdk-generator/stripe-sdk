<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTestHelpersIssuingAuthorizationsAuthorizationCaptureBodyPurchaseDetailsReceipt;

final class PostTestHelpersIssuingAuthorizationsAuthorizationCaptureBodyPurchaseDetails extends DTO
{
    public PostTestHelpersIssuingAuthorizationsAuthorizationCaptureBodyPurchaseDetailsFleet $fleet;

    public PostTestHelpersIssuingAuthorizationsAuthorizationCaptureBodyPurchaseDetailsFlight $flight;

    public PostTestHelpersIssuingAuthorizationsAuthorizationCaptureBodyPurchaseDetailsFuel $fuel;

    public PostTestHelpersIssuingAuthorizationsAuthorizationCaptureBodyPurchaseDetailsLodging $lodging;

    public PostTestHelpersIssuingAuthorizationsAuthorizationCaptureBodyPurchaseDetailsReceipt $receipt;

    #[Length(max: 5000)]
    public string $reference;
}
