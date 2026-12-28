<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Climate\Orders;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\Climate\Orders\Post\Beneficiary;

final class Post extends DTO
{
    public int $amount;

    public Beneficiary $beneficiary;

    #[Length(max: 5000)]
    public string $currency;

    public StringMap $expand;

    public StringMap $metadata;

    public string $metric_tons;

    #[Required, Length(max: 5000)]
    public string $product;
}
