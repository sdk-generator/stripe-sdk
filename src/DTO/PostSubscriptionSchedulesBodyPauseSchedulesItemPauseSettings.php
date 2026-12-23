<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{InvoicingBehavior, Type100};

final class PostSubscriptionSchedulesBodyPauseSchedulesItemPauseSettings extends DTO
{
    public PostSubscriptionSchedulesBodyPauseSchedulesItemPauseSettingsBillFor $bill_for;

    public InvoicingBehavior $invoicing_behavior;

    public Type100 $type;
}
