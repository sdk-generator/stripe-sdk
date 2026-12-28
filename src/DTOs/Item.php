<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{LineItemsDiscountAmountArray, LineItemsTaxAmountArray, StringMap};

final class Item extends DTO
{
    public ?LineItemsAdjustableQuantity $adjustable_quantity;

    #[Required]
    public int $amount_discount;

    #[Required]
    public int $amount_subtotal;

    #[Required]
    public int $amount_tax;

    #[Required]
    public int $amount_total;

    #[Required]
    public string $currency;

    #[Length(max: 5000), NullableField]
    public ?string $description;

    public LineItemsDiscountAmountArray $discounts;

    #[Required, Length(max: 5000)]
    public string $id;

    public ?StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'item';

    public ?Price $price;

    public ?int $quantity;

    public LineItemsTaxAmountArray $taxes;
}
