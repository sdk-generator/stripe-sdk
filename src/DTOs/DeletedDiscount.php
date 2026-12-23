<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Discriminator, Length, NullableField, Required, Wire};
use \SDKRuntime\Models\DTO;

final class DeletedDiscount extends DTO
{
    #[Length(max: 5000), NullableField]
    public ?string $checkout_session;

    #[Discriminator('deleted', ['true' => DeletedCustomer::class], whenMissing: Customer::class)]
    public string|Customer|DeletedCustomer|null $customer;

    #[Length(max: 5000), NullableField]
    public ?string $customer_account;

    #[Wire('deleted')]
    public const bool DELETED = true;

    #[Required, Length(max: 5000)]
    public string $id;

    #[Length(max: 5000), NullableField]
    public ?string $invoice;

    #[Length(max: 5000), NullableField]
    public ?string $invoice_item;

    #[Wire('object')]
    public const string OBJECT = 'discount';

    public string|PromotionCode|null $promotion_code;

    #[Required]
    public DiscountSource $source;

    #[Required]
    public int $start;

    #[Length(max: 5000), NullableField]
    public ?string $subscription;

    #[Length(max: 5000), NullableField]
    public ?string $subscription_item;
}
