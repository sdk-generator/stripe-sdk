<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;

final class GetTerminalConfigurationsQuery extends QueryParams
{
    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public bool $is_account_default;

    public int $limit;

    #[Length(max: 5000)]
    public string $starting_after;
}
