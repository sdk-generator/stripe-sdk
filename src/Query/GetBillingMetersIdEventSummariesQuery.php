<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\ValueGroupingWindow;

final class GetBillingMetersIdEventSummariesQuery extends QueryParams
{
    #[Required, Length(max: 5000)]
    public string $customer;

    #[Required]
    public int $end_time;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Required]
    public int $start_time;

    #[Length(max: 5000)]
    public string $starting_after;

    public ValueGroupingWindow $value_grouping_window;
}
