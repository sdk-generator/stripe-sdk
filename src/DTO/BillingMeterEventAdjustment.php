<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\Status8;

final class BillingMeterEventAdjustment extends DTO
{
    public ?BillingMeterResourceBillingMeterEventAdjustmentCancel $cancel;

    #[Required, Length(max: 100)]
    public string $event_name;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'billing.meter_event_adjustment';

    #[Required]
    public Status8 $status;

    #[Wire('type')]
    public const string TYPE = 'cancel';
}
