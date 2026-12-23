<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountSessionsBodyComponentsPayoutsFeatures extends DTO
{
    public bool $disable_stripe_user_authentication;

    public bool $edit_payout_schedule;

    public bool $external_account_collection;

    public bool $instant_payouts;

    public bool $standard_payouts;
}
