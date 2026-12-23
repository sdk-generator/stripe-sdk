<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountSessionsBodyComponentsInstantPayoutsPromotionFeatures extends DTO
{
    public bool $disable_stripe_user_authentication;

    public bool $external_account_collection;

    public bool $instant_payouts;
}
