<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\Canceled\Option1;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\Duplicate\Option1 as DuplicateOption1;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\Fraudulent\Option1 as FraudulentOption1;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\MerchandiseNotAsDescribed\Option1 as MerchandiseNotAsDescribedOption1;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\NoValidAuthorization\Option1 as NoValidAuthorizationOption1;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\NotReceived\Option1 as NotReceivedOption1;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\Other\Option1 as OtherOption1;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\ServiceNotAsDescribed\Option1 as ServiceNotAsDescribedOption1;
use \StripeSDK\Enums\IssuingDisputeEvidenceReason;

final class Evidence extends DTO
{
    public string|Option1 $canceled;

    public string|DuplicateOption1 $duplicate;

    public string|FraudulentOption1 $fraudulent;

    public string|MerchandiseNotAsDescribedOption1 $merchandise_not_as_described;

    public string|NoValidAuthorizationOption1 $no_valid_authorization;

    public string|NotReceivedOption1 $not_received;

    public string|OtherOption1 $other;

    public IssuingDisputeEvidenceReason $reason;

    public string|ServiceNotAsDescribedOption1 $service_not_as_described;
}
