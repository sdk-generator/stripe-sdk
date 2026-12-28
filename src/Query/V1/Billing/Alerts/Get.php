<?php
declare(strict_types=1);

namespace StripeSDK\Query\V1\Billing\Alerts;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\AlertAlertType;

final class Get extends QueryParams
{
    public AlertAlertType $alert_type;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $meter;

    #[Length(max: 5000)]
    public string $starting_after;
}
