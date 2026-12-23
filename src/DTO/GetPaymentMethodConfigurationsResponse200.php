<?php
declare(strict_types=1);

namespace StripeSDK\DTO;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\GetPaymentMethodConfigurationsResponse200Data;

final class GetPaymentMethodConfigurationsResponse200 extends DTO
{
    #[Required]
    public GetPaymentMethodConfigurationsResponse200Data $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/payment_method_configurations'), Length(max: 5000)]
    public string $url;
}
