<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\CreatedCurrencyEndingBeforeExpandLimitPayoutSourceStartingAfterTypeQueryCreatedOption1;

final class CreatedCurrencyEndingBeforeExpandLimitPayoutSourceStartingAfterTypeQuery extends QueryParams
{
    public int|CreatedCurrencyEndingBeforeExpandLimitPayoutSourceStartingAfterTypeQueryCreatedOption1 $created;

    public string $currency;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $payout;

    #[Length(max: 5000)]
    public string $source;

    #[Length(max: 5000)]
    public string $starting_after;

    #[Length(max: 5000)]
    public string $type;
}
