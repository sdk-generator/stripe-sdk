<?php
declare(strict_types=1);

namespace StripeSDK\Query;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Request\QueryParams;
use \StripeSDK\Collections\StringMap;
use \StripeSDK\Enums\{DeviceType, Status42};

final class GetTerminalReadersQuery extends QueryParams
{
    public DeviceType $device_type;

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

    public Status42 $status;
}
