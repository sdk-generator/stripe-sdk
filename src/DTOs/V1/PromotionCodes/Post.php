<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PromotionCodes;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTOs\V1\PromotionCodes\Post\{Promotion, Restrictions};

final class Post extends DTO
{
    public bool $active;

    #[Length(max: 500)]
    public string $code;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    public StringMap $expand;

    public int $expires_at;

    public int $max_redemptions;

    public StringMap $metadata;

    #[Required]
    public Promotion $promotion;

    public Restrictions $restrictions;
}
