<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\CurrencyOptionTaxBehavior;

final class ShippingRate extends DTO
{
    #[Required]
    public bool $active;

    #[Required]
    public int $created;

    public ?ShippingRateDeliveryEstimate $delivery_estimate;

    #[Length(max: 5000), NullableField]
    public ?string $display_name;

    public ShippingRateFixedAmount $fixed_amount;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Wire('object')]
    public const string OBJECT = 'shipping_rate';

    public ?CurrencyOptionTaxBehavior $tax_behavior;

    public string|TaxCode|null $tax_code;

    #[Wire('type')]
    public const string TYPE = 'fixed_amount';
}
