<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\{Required, Wire};
use \SDKRuntime\Models\DTO;

final class SubscriptionsResourcePausedStatusDetailsPublic extends DTO
{
    #[Required]
    public SubscriptionsResourcePausedStatusDetailsSubscription $subscription;

    #[Required]
    public int $transitioned_at;

    #[Wire('type')]
    public const string TYPE = 'subscription';
}
