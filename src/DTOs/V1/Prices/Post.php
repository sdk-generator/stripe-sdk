<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Prices;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{PostPricesBodyCurrencyOptions, PostPricesBodyTiers, StringMap};
use \StripeSDK\DTOs\V1\Prices\Post\{CustomUnitAmount, ProductData, Recurring, TransformQuantity};
use \StripeSDK\Enums\V1\Prices\{PostBillingScheme, PostTaxBehavior, PostTiersMode};

final class Post extends DTO
{
    public bool $active;

    public PostBillingScheme $billing_scheme;

    #[Required]
    public string $currency;

    public PostPricesBodyCurrencyOptions $currency_options;

    public CustomUnitAmount $custom_unit_amount;

    public StringMap $expand;

    #[Length(max: 200)]
    public string $lookup_key;

    public StringMap $metadata;

    #[Length(max: 5000)]
    public string $nickname;

    #[Length(max: 5000)]
    public string $product;

    public ProductData $product_data;

    public Recurring $recurring;

    public PostTaxBehavior $tax_behavior;

    public PostPricesBodyTiers $tiers;

    public PostTiersMode $tiers_mode;

    public bool $transfer_lookup_key;

    public TransformQuantity $transform_quantity;

    public int $unit_amount;

    public string $unit_amount_decimal;
}
