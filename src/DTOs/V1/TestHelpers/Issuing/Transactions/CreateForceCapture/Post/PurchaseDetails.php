<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateForceCapture\Post;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsReceipt;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateForceCapture\Post\PurchaseDetails\{
    Fleet, Flight, Fuel, Lodging
};

final class PurchaseDetails extends DTO
{
    public Fleet $fleet;

    public Flight $flight;

    public Fuel $fuel;

    public Lodging $lodging;

    public PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetailsReceipt $receipt;

    #[Length(max: 5000)]
    public string $reference;
}
