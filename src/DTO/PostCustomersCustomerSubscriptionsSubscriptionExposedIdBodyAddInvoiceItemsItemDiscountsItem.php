<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;

final class PostCustomersCustomerSubscriptionsSubscriptionExposedIdBodyAddInvoiceItemsItemDiscountsItem extends DTO
{
    #[Length(max: 5000)]
    public string $coupon;

    #[Length(max: 5000)]
    public string $discount;

    #[Length(max: 5000)]
    public string $promotion_code;
}
