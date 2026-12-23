<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\StringMap;

final class PostBillingMeterEventAdjustmentsBody extends DTO
{
    public PostBillingMeterEventAdjustmentsBodyCancel $cancel;

    #[Required, Length(max: 100)]
    public string $event_name;

    public StringMap $expand;

    #[Wire('type')]
    public const string TYPE = 'cancel';
}
