<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{NetworkStatus, Type23};

final class PostSourcesSourceBodyMandateAcceptance extends DTO
{
    public int $date;

    public string $ip;

    public PostSourcesSourceBodyMandateAcceptanceOffline $offline;

    public PostSourcesSourceBodyMandateAcceptanceOnline $online;

    #[Required, Length(max: 5000)]
    public NetworkStatus $status;

    #[Length(max: 5000)]
    public Type23 $type;

    #[Length(max: 5000)]
    public string $user_agent;
}
