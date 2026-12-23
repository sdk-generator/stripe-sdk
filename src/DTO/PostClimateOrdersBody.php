<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostClimateOrdersBody extends DTO
{
    public int $amount;

    public PostClimateOrdersBodyBeneficiary $beneficiary;

    #[Length(max: 5000)]
    public string $currency;

    public StringMap $expand;

    public StringMap $metadata;

    public string $metric_tons;

    #[Required, Length(max: 5000)]
    public string $product;
}
