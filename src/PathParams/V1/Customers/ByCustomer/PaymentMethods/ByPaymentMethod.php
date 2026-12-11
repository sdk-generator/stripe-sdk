<?php

declare(strict_types=1);

namespace StripeSDK\PathParams\V1\Customers\ByCustomer\PaymentMethods;

final class ByPaymentMethod extends \SDKGenerator\Runtime\PathParams
{
    public const array REQUIRED_FIELDS = [
        'customer',
        'payment_method',
    ];

    protected const array VALIDATION = [
        'customer' => [
            'maxLength' => 5000,
        ],
        'payment_method' => [
            'maxLength' => 5000,
        ],
    ];

    public string $customer {
        set {
            $this->assigning('customer', $value);
            $this->customer = $value;
        }
    }
    public string $payment_method {
        set {
            $this->assigning('payment_method', $value);
            $this->payment_method = $value;
        }
    }

    public function __construct(string $customer, string $payment_method)
    {
        $this->customer = $customer;
        $this->payment_method = $payment_method;
        $this->validateLevel('request');
    }
}
