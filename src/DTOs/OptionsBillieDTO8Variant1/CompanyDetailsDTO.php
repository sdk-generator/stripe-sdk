<?php

declare(strict_types=1);

namespace StripeSDK\DTOs\OptionsBillieDTO8Variant1;

final class CompanyDetailsDTO extends \SDKGenerator\Runtime\AnyOf
{
    protected const array TYPES = [\StripeSDK\DTOs\CompanyDetailsDTO8Variant1\DTO8Variant1DTO::class, \StripeSDK\Enums\CompanyDetailsDTO8Variant2\DTO8Variant2Enum::class];
    protected const array SELECTOR = [
        [
            'json' => [
                'object',
            ],
            'enum' => [
                'registration_type' => [
                    '',
                    'ch_ein',
                    'de_hrb',
                    'dk_cvr',
                    'es_cif',
                    'fi_tunnus',
                    'fr_siren',
                    'fr_siret',
                    'it_rea',
                    'nl_kvk',
                    'no_org_number',
                    'no_pno',
                    'se_org_number',
                    'se_pno',
                    'uk_crn',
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
