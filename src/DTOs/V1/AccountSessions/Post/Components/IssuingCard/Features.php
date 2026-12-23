<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\AccountSessions\Post\Components\IssuingCard;

use \SDKRuntime\Models\DTO;

final class Features extends DTO
{
    public bool $card_management;

    public bool $card_spend_dispute_management;

    public bool $cardholder_management;

    public bool $spend_control_management;
}
