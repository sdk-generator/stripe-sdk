<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\Billing;

use \SDKRuntime\Attributes\{Length, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\BillingMeterResourceBillingMeterEventAdjustmentCancel;
use \StripeSDK\Enums\Billing\MeterEventAdjustmentStatus;

final class MeterEventAdjustment extends DTO
{
    public ?BillingMeterResourceBillingMeterEventAdjustmentCancel $cancel;

    #[Required, Length(max: 100)]
    public string $event_name;

    #[Required]
    public bool $livemode;

    #[Wire('object')]
    public const string OBJECT = 'billing.meter_event_adjustment';

    #[Required]
    public MeterEventAdjustmentStatus $status;

    #[Wire('type')]
    public const string TYPE = 'cancel';
}
