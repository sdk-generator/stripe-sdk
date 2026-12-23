<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetPromotionCodesQueryCreatedOption1;

final class GetPromotionCodesQuery extends QueryParams
{
    public bool $active;

    #[Length(max: 5000)]
    public string $code;

    #[Length(max: 5000)]
    public string $coupon;

    public int|GetPromotionCodesQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $customer;

    #[Length(max: 5000)]
    public string $customer_account;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;
}
