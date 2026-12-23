<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateUnlinkedRefund;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\TestHelpers\Issuing\Transactions\CreateUnlinkedRefund\Post\{MerchantData, PurchaseDetails};

final class Post extends DTO
{
    #[Required]
    public int $amount;

    #[Required, Length(max: 5000)]
    public string $card;

    public string $currency;

    public StringMap $expand;

    public MerchantData $merchant_data;

    public PurchaseDetails $purchase_details;
}
