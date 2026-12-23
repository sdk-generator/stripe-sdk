<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\AlertType;

final class GetBillingAlertsQuery extends QueryParams
{
    public AlertType $alert_type;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $meter;

    #[Length(max: 5000)]
    public string $starting_after;
}
