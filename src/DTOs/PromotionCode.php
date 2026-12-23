<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PromotionCode extends DTO
{
    #[Required]
    public bool $active;

    #[Required, Length(max: 5000)]
    public string $code;

    #[Required]
    public int $created;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class)]
    public string|Customer|DeletedCustomer|null $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    public ?int $expires_at;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    public ?int $max_redemptions;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'promotion_code';

    #[Required]
    public PromotionCodesResourcePromotion $promotion;

    #[Required]
    public PromotionCodesResourceRestrictions $restrictions;

    #[Required]
    public int $times_redeemed;
}
