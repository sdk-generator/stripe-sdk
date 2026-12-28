<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Accounts\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Accounts\Post\Controller\{Fees, Losses, StripeDashboard};
use \StripeSDK\Enums\AccountUnificationAccountControllerRequirementCollection;

final class Controller extends DTO
{
    public Fees $fees;

    public Losses $losses;

    public AccountUnificationAccountControllerRequirementCollection $requirement_collection;

    public StripeDashboard $stripe_dashboard;
}
