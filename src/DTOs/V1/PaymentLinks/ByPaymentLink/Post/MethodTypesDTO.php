<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\V1\PaymentLinks\ByPaymentLink\Post;

final class MethodTypesDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\Collections\MethodTypesDTO7Variant1Array\DTO7Variant1Collection::class, \StripeSDK\Enums\MethodTypesDTO7Variant2\DTO7Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'array',
            ],
            'items' => [
                'json' => [
                    'string',
                ],
                'rules' => [
                    'enum' => [
                        'affirm',
                        'afterpay_clearpay',
                        'alipay',
                        'alma',
                        'au_becs_debit',
                        'bacs_debit',
                        'bancontact',
                        'billie',
                        'bizum',
                        'blik',
                        'boleto',
                        'card',
                        'cashapp',
                        'eps',
                        'fpx',
                        'giropay',
                        'grabpay',
                        'ideal',
                        'klarna',
                        'konbini',
                        'link',
                        'mb_way',
                        'mobilepay',
                        'multibanco',
                        'oxxo',
                        'p24',
                        'pay_by_bank',
                        'paynow',
                        'paypal',
                        'paypay',
                        'payto',
                        'pix',
                        'promptpay',
                        'satispay',
                        'sepa_debit',
                        'sequra',
                        'sofort',
                        'sunbit',
                        'swish',
                        'twint',
                        'upi',
                        'us_bank_account',
                        'wechat_pay',
                        'zip',
                    ],
                ],
            ],
        ],
        [
            'json' => [
                'string',
            ],
            'rules' => [
                'enum' => [
                    '',
                ],
            ],
        ],
    ];
}
