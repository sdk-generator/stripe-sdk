<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\Canceled\Option1;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\Duplicate\Option1 as Option12;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\Fraudulent\Option1 as Option13;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\MerchandiseNotAsDescribed\Option1 as Option14;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\NoValidAuthorization\Option1 as Option15;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\NotReceived\Option1 as Option16;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\Other\Option1 as Option17;
use \StripeSDK\DTOs\V1\Issuing\Disputes\ByDispute\Post\Evidence\ServiceNotAsDescribed\Option1 as Option18;
use \StripeSDK\Enums\V1\Issuing\Disputes\ByDispute\Post\EvidenceReason;

final class Evidence extends DTO
{
    public string|Option1 $canceled;

    public string|Option12 $duplicate;

    public string|Option13 $fraudulent;

    public string|Option14 $merchandise_not_as_described;

    public string|Option15 $no_valid_authorization;

    public string|Option16 $not_received;

    public string|Option17 $other;

    public EvidenceReason $reason;

    public string|Option18 $service_not_as_described;
}
