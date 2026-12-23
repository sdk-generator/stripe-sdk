<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Required;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    AccountUnificationAccountControllerRequirementCollection, AccountUnificationAccountControllerType
};

final class AccountUnificationAccountController extends DTO
{
    public AccountUnificationAccountControllerFees $fees;

    public bool $is_controller;

    public AccountUnificationAccountControllerLosses $losses;

    public AccountUnificationAccountControllerRequirementCollection $requirement_collection;

    public AccountUnificationAccountControllerStripeDashboard $stripe_dashboard;

    #[Required]
    public AccountUnificationAccountControllerType $type;
}
