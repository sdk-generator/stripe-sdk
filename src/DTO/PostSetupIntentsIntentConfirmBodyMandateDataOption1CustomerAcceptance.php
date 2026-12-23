<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \stdClass;
use \SDKRuntime\Attributes\{Length, Required};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Type23;

final class PostSetupIntentsIntentConfirmBodyMandateDataOption1CustomerAcceptance extends DTO
{
    public int $accepted_at;

    public stdClass $offline;

    public PostSetupIntentsIntentConfirmBodyMandateDataOption1CustomerAcceptanceOnline $online;

    #[Required, Length(max: 5000)]
    public Type23 $type;
}
