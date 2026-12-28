<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConnectEmbeddedPayoutsFeatures extends DTO
{
    #[Required]
    public bool $disable_stripe_user_authentication;

    #[Required]
    public bool $edit_payout_schedule;

    #[Required]
    public bool $external_account_collection;

    #[Required]
    public bool $instant_payouts;

    #[Required]
    public bool $standard_payouts;
}
