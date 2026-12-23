<?php
declare(strict_types=1);

namespace StripeSDK\Enums\V1\Terminal\Configurations\ByConfiguration\Post\Wifi;

enum Option1Type: string
{
    case EnterpriseEapPeap = 'enterprise_eap_peap';
    case EnterpriseEapTls = 'enterprise_eap_tls';
    case PersonalPsk = 'personal_psk';
}
