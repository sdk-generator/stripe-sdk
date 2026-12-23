<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConnectEmbeddedIssuingCardsListFeatures extends DTO
{
    #[Required]
    public bool $card_management;

    #[Required]
    public bool $card_spend_dispute_management;

    #[Required]
    public bool $cardholder_management;

    #[Required]
    public bool $disable_stripe_user_authentication;

    #[Required]
    public bool $spend_control_management;
}
