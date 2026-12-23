<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\V1\Terminal\Readers\Get\{QueryDeviceType, QueryStatus};

final class GetTerminalReadersQuery extends QueryParams
{
    public QueryDeviceType $device_type;

    #[Length(max: 5000)]
    public string $ending_before;

    public StringMap $expand;

    public int $limit;

    #[Length(max: 5000)]
    public string $location;

    #[Length(max: 5000)]
    public string $serial_number;

    #[Length(max: 5000)]
    public string $starting_after;

    public QueryStatus $status;
}
