<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Attributes\Length;
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\{LinkedAccountOptionsCommonPermissions, LinkedAccountOptionsCommonPrefetch};

final class LinkedAccountOptionsCommon extends DTO
{
    public PaymentFlowsPrivatePaymentMethodsFinancialConnectionsCommonLinkedAccountOptionsFilters $filters;

    public LinkedAccountOptionsCommonPermissions $permissions;

    public ?LinkedAccountOptionsCommonPrefetch $prefetch;

    #[Length(max: 5000)]
    public string $return_url;
}
