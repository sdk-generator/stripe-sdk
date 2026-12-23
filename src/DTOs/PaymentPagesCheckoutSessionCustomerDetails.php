<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Length, NullableField};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentPagesCheckoutSessionCustomerDetailsTaxIds;
use \StripeSDK\Enums\PaymentPagesCheckoutSessionCustomerDetailsTaxExempt;

final class PaymentPagesCheckoutSessionCustomerDetails extends DTO
{
    public ?Address $address;

    #[Length(max: 150), NullableField]
    public ?string $business_name;

    #[Length(max: 5000), NullableField]
    public ?string $email;

    #[Length(max: 150), NullableField]
    public ?string $individual_name;

    #[Length(max: 5000), NullableField]
    public ?string $name;

    #[Length(max: 5000), NullableField]
    public ?string $phone;

    public ?PaymentPagesCheckoutSessionCustomerDetailsTaxExempt $tax_exempt;

    public ?PaymentPagesCheckoutSessionCustomerDetailsTaxIds $tax_ids;
}
