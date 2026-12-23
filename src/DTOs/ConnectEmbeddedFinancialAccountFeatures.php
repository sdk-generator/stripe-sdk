<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;

final class ConnectEmbeddedFinancialAccountFeatures extends DTO
{
    #[Required]
    public bool $disable_stripe_user_authentication;

    #[Required]
    public bool $external_account_collection;

    #[Required]
    public bool $send_money;

    #[Required]
    public bool $transfer_balance;
}
