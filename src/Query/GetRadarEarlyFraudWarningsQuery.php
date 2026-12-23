<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\DTO\GetRadarEarlyFraudWarningsQueryCreatedOption1;

final class GetRadarEarlyFraudWarningsQuery extends QueryParams
{
    public string $charge;

    public int|GetRadarEarlyFraudWarningsQueryCreatedOption1 $created;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $payment_intent;

    #[Length(max: 5000)]
    public string $starting_after;
}
