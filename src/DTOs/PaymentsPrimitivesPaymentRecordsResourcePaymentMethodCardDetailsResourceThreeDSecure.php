<?php
declare(strict_types=1);

namespace StripeSDK\DTOs;

use \SDKRuntime\Models\DTO;
use \StripeSDK\Enums\{
    AuthenticationFlow, ElectronicCommerceIndicator, ExemptionIndicator, Result3, ResultReason, Version
};

final class PaymentsPrimitivesPaymentRecordsResourcePaymentMethodCardDetailsResourceThreeDSecure extends DTO
{
    public ?AuthenticationFlow $authentication_flow;

    public ?ElectronicCommerceIndicator $electronic_commerce_indicator;

    public ?ExemptionIndicator $exemption_indicator;

    public ?bool $exemption_indicator_applied;

    public ?Result3 $result;

    public ?ResultReason $result_reason;

    public ?Version $version;
}
