<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostProductCatalogTrialOffersBody extends DTO
{
    public bool $active;

    #[Required]
    public PostProductCatalogTrialOffersBodyDuration $duration;

    #[Required]
    public PostProductCatalogTrialOffersBodyEndBehavior $end_behavior;

    public StringMap $expand;

    #[Length(max: 255)]
    public string $nickname;

    #[Required, Length(max: 5000)]
    public string $price;
}
