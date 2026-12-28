<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PriceTierArray, StringMap};
use \StripeSDK\Collections\Price\CurrencyOptions;
use \StripeSDK\Enums\{CurrencyOptionTaxBehavior, PlanBillingScheme, PlanTiersMode};
use \StripeSDK\Enums\Price\Type;

final class Price extends DTO
{
    #[Required]
    public bool $active;

    #[Required]
    public PlanBillingScheme $billing_scheme;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    public CurrencyOptions $currency_options;

    public ?CustomUnitAmount $custom_unit_amount;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Length(max: 5000), NullableField]
    public ?string $lookup_key;

    #[Required]
    public StringMap $metadata;

    #[Length(max: 5000), NullableField]
    public ?string $nickname;

    #[Wire('object')]
    public const string OBJECT = 'price';

    #[Discriminator('deleted', ['true' => DeletedProduct::class], whenMissing: Product::class), Required]
    public string|Product|DeletedProduct $product;

    public ?Recurring $recurring;

    public ?CurrencyOptionTaxBehavior $tax_behavior;

    public PriceTierArray $tiers;

    public ?PlanTiersMode $tiers_mode;

    public ?TransformQuantity $transform_quantity;

    #[Required]
    public Type $type;

    public ?int $unit_amount;

    public ?string $unit_amount_decimal;
}
