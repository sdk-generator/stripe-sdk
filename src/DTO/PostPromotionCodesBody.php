<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostPromotionCodesBody extends DTO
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
    public PostPromotionCodesBodyPromotion $promotion;

    public PostPromotionCodesBodyRestrictions $restrictions;
}
