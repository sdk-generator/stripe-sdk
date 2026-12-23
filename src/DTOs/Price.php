<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PriceCurrencyOptions, PriceTiers, StringMap};
use \StripeSDK\Enums\{BillingScheme, TaxBehavior2, TiersMode, Type62};

final class Price extends DTO
{
    #[Required]
    public bool $active;

    #[Required]
    public BillingScheme $billing_scheme;

    #[Required]
    public int $created;

    #[Required]
    public string $currency;

    public PriceCurrencyOptions $currency_options;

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

    public ?TaxBehavior2 $tax_behavior;

    public PriceTiers $tiers;

    public ?TiersMode $tiers_mode;

    public ?TransformQuantity $transform_quantity;

    #[Required]
    public Type62 $type;

    public ?int $unit_amount;

    public ?string $unit_amount_decimal;
}
