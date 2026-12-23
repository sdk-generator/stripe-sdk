<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\RequirementCollection;

final class PostAccountsBodyController extends DTO
{
    public PostAccountsBodyControllerFees $fees;

    public PostAccountsBodyControllerLosses $losses;

    public RequirementCollection $requirement_collection;

    public PostAccountsBodyControllerStripeDashboard $stripe_dashboard;
}
