<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\{GetPricesQueryCreatedOption1, GetPricesQueryRecurring};
use \StripeSDK\Enums\Type60;

final class GetPricesQuery extends QueryParams
{
    public bool $active;

    public int|GetPricesQueryCreatedOption1 $created;

    public string $currency;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    public StringMap $lookup_keys;

    #[Length(max: 5000)]
    public string $product;

    public GetPricesQueryRecurring $recurring;

    #[Length(max: 5000)]
    public string $starting_after;

    public Type60 $type;
}
