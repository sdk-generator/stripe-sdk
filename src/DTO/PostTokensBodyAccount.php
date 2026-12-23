<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\BusinessType;

final class PostTokensBodyAccount extends DTO
{
    public BusinessType $business_type;

    public PostTokensBodyAccountCompany $company;

    public PostTokensBodyAccountIndividual $individual;

    public bool $tos_shown_and_accepted;
}
