<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\InvoicingBehavior;

final class SubscriptionSchedulesResourcePauseSchedulePauseSettings extends DTO
{
    #[Required]
    public SubscriptionSchedulesResourcePauseScheduleBillFor $bill_for;

    #[Required]
    public InvoicingBehavior $invoicing_behavior;

    #[Wire('type')]
    public const string TYPE = 'subscription';
}
