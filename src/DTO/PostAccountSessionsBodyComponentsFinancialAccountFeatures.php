<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;

final class PostAccountSessionsBodyComponentsFinancialAccountFeatures extends DTO
{
    public bool $disable_stripe_user_authentication;

    public bool $external_account_collection;

    public bool $send_money;

    public bool $transfer_balance;
}
