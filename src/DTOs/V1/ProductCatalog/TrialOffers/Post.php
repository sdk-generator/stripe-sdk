<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\ProductCatalog\TrialOffers;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\ProductCatalog\TrialOffers\Post\{Duration, EndBehavior};

final class Post extends DTO
{
    public bool $active;

    #[Required]
    public Duration $duration;

    #[Required]
    public EndBehavior $end_behavior;

    public StringMap $expand;

    #[Length(max: 255)]
    public string $nickname;

    #[Required, Length(max: 5000)]
    public string $price;
}
