<?php
declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentMethodConfigurations\Get;

use \SDKRuntime\Attributes\{Length, Pattern, Required, Wire};
use \SDKRuntime\Models\DTO;
use \StripeSDK\Collections\PaymentMethodConfigurationArray;

final class Response200 extends DTO
{
    #[Required]
    public PaymentMethodConfigurationArray $data;

    #[Required]
    public bool $has_more;

    #[Wire('object')]
    public const string OBJECT = 'list';

    #[Required, Pattern('^/v1/payment_method_configurations'), Length(max: 5000)]
    public string $url;
}
