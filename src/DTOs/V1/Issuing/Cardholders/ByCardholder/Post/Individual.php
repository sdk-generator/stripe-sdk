<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post;

use \SDKRuntime\Models\DTO;
use \StripeSDK\DTOs\V1\Issuing\Cardholders\ByCardholder\Post\Individual\{CardIssuing, Dob, Verification};

final class Individual extends DTO
{
    public CardIssuing $card_issuing;

    public Dob $dob;

    public string $first_name;

    public string $last_name;

    public Verification $verification;
}
