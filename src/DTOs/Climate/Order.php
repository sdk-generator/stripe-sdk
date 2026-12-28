<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Climate;

use \SDKRuntime\Attributes\{Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{ClimateRemovalsOrderDeliveriesArray, StringMap};
use \StripeSDK\DTOs\ClimateRemovalsBeneficiary;
use \StripeSDK\Enums\Climate\{OrderCancellationReason, OrderStatus};

final class Order extends DTO
{
    #[Required]
    public int $amount_fees;

    #[Required]
    public int $amount_subtotal;

    #[Required]
    public int $amount_total;

    public ClimateRemovalsBeneficiary $beneficiary;

    public ?int $canceled_at;

    public ?OrderCancellationReason $cancellation_reason;

    #[Length(max: 5000), NullableField]
    public ?string $certificate;

    public ?int $confirmed_at;

    #[Required]
    public int $created;

    #[Required, Length(max: 5000)]
    public string $currency;

    public ?int $delayed_at;

    public ?int $delivered_at;

    #[Required]
    public ClimateRemovalsOrderDeliveriesArray $delivery_details;

    #[Required]
    public int $expected_delivery_year;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Required]
    public bool $livemode;

    #[Required]
    public StringMap $metadata;

    #[Required]
    public string $metric_tons;

    #[Wire('object')]
    public const string OBJECT = 'climate.order';

    #[Required]
    public string|Product $product;

    public ?int $product_substituted_at;

    #[Required]
    public OrderStatus $status;
}
