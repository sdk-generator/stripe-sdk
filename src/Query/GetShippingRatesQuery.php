<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetShippingRatesQueryCreatedOption1;

final class GetShippingRatesQuery extends QueryParams
{
    public bool $active;

    public int|GetShippingRatesQueryCreatedOption1 $created;

    public string $currency;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;
}
