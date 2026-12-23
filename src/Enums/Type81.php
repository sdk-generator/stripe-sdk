<?php
declare(strict_types=1);

namespace StripeSDK\Enums;

enum Type81: string
{
    case EnterpriseEapPeap = 'enterprise_eap_peap';
    case EnterpriseEapTls = 'enterprise_eap_tls';
    case PersonalPsk = 'personal_psk';
}
