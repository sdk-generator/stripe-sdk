<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountSessions\Post\Components\IssuingCardsList;

use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    public bool $card_management;

    public bool $card_spend_dispute_management;

    public bool $cardholder_management;

    public bool $disable_stripe_user_authentication;

    public bool $spend_control_management;
}
