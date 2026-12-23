<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetSetupAttemptsQueryCreatedOption1;

final class GetSetupAttemptsQuery extends QueryParams
{
    public int|GetSetupAttemptsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Required, Length(max: 5000)]
    public string $setup_intent;

    #[Length(max: 5000)]
    public string $starting_after;
}
