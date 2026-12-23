<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostTestHelpersIssuingTransactionsCreateForceCaptureBody extends DTO
{
    #[Required]
    public int $amount;

    #[Required, Length(max: 5000)]
    public string $card;

    public string $currency;

    public StringMap $expand;

    public PostTestHelpersIssuingTransactionsCreateForceCaptureBodyMerchantData $merchant_data;

    public PostTestHelpersIssuingTransactionsCreateForceCaptureBodyPurchaseDetails $purchase_details;
}
