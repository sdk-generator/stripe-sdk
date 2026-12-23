<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountSessions\Post\Components\Balances;

use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    public bool $disable_stripe_user_authentication;

    public bool $edit_payout_schedule;

    public bool $external_account_collection;

    public bool $instant_payouts;

    public bool $standard_payouts;
}
