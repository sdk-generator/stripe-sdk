<?php

declare(strict_types=1);

namespace StripeSDK\Enums\Type;

/**
 * The type of the tax ID, one of `ad_nrt`, `ar_cuit`, `eu_vat`, `bo_tin`, `br_cnpj`, `br_cpf`, `cn_tin`, `co_nit`, `cr_tin`, `do_rcn`, `ec_ruc`, `eu_oss_vat`, `hr_oib`, `pe_ruc`, `ro_tin`, `rs_pib`, `sv_nit`, `uy_ruc`, `ve_rif`, `vn_tin`, `gb_vat`, `nz_gst`, `au_abn`, `au_arn`, `in_gst`, `no_vat`, `no_voec`, `za_vat`, `ch_vat`, `mx_rfc`, `sg_uen`, `ru_inn`, `ru_kpp`, `ca_bn`, `hk_br`, `es_cif`, `pl_nip`, `it_cf`, `fo_vat`, `gi_tin`, `py_ruc`, `tw_vat`, `th_vat`, `jp_cn`, `jp_rn`, `jp_trn`, `li_uid`, `li_vat`, `lk_vat`, `my_itn`, `us_ein`, `kr_brn`, `ca_qst`, `ca_gst_hst`, `ca_pst_bc`, `ca_pst_mb`, `ca_pst_sk`, `my_sst`, `sg_gst`, `ae_trn`, `cl_tin`, `sa_vat`, `id_npwp`, `my_frp`, `il_vat`, `ge_vat`, `ua_vat`, `is_vat`, `bg_uic`, `hu_tin`, `si_tin`, `ke_pin`, `tr_tin`, `eg_tin`, `ph_tin`, `al_tin`, `bh_vat`, `kz_bin`, `ng_tin`, `om_vat`, `de_stn`, `ch_uid`, `tz_vat`, `uz_vat`, `uz_tin`, `md_vat`, `ma_vat`, `by_tin`, `ao_tin`, `bs_tin`, `bb_tin`, `cd_nif`, `mr_nif`, `me_pib`, `zw_tin`, `ba_tin`, `gn_nif`, `mk_vat`, `sr_fin`, `sn_ninea`, `am_tin`, `np_pan`, `tj_tin`, `ug_tin`, `zm_tin`, `kh_tin`, `aw_tin`, `az_tin`, `bd_bin`, `bj_ifu`, `et_tin`, `kg_tin`, `la_tin`, `cm_niu`, `cv_nif`, `bf_ifu`, `ic_nif`, or `unknown`
 *
 * Used by:
 * - invoices_resource_invoice_tax_id.Type
 * - payment_pages_checkout_session_tax_id.Type
 * - tax_id.Type
 * - tax_product_resource_customer_details_resource_tax_id.Type
 */
enum TaxIdEnum: string
{
    case AdNrt = 'ad_nrt';
    case AeTrn = 'ae_trn';
    case AlTin = 'al_tin';
    case AmTin = 'am_tin';
    case AoTin = 'ao_tin';
    case ArCuit = 'ar_cuit';
    case AuAbn = 'au_abn';
    case AuArn = 'au_arn';
    case AwTin = 'aw_tin';
    case AzTin = 'az_tin';
    case BaTin = 'ba_tin';
    case BbTin = 'bb_tin';
    case BdBin = 'bd_bin';
    case BfIfu = 'bf_ifu';
    case BgUic = 'bg_uic';
    case BhVat = 'bh_vat';
    case BjIfu = 'bj_ifu';
    case BoTin = 'bo_tin';
    case BrCnpj = 'br_cnpj';
    case BrCpf = 'br_cpf';
    case BsTin = 'bs_tin';
    case ByTin = 'by_tin';
    case CaBn = 'ca_bn';
    case CaGstHst = 'ca_gst_hst';
    case CaPstBc = 'ca_pst_bc';
    case CaPstMb = 'ca_pst_mb';
    case CaPstSk = 'ca_pst_sk';
    case CaQst = 'ca_qst';
    case CdNif = 'cd_nif';
    case ChUid = 'ch_uid';
    case ChVat = 'ch_vat';
    case ClTin = 'cl_tin';
    case CmNiu = 'cm_niu';
    case CnTin = 'cn_tin';
    case CoNit = 'co_nit';
    case CrTin = 'cr_tin';
    case CvNif = 'cv_nif';
    case DeStn = 'de_stn';
    case DoRcn = 'do_rcn';
    case EcRuc = 'ec_ruc';
    case EgTin = 'eg_tin';
    case EsCif = 'es_cif';
    case EtTin = 'et_tin';
    case EuOssVat = 'eu_oss_vat';
    case EuVat = 'eu_vat';
    case FoVat = 'fo_vat';
    case GbVat = 'gb_vat';
    case GeVat = 'ge_vat';
    case GiTin = 'gi_tin';
    case GnNif = 'gn_nif';
    case HkBr = 'hk_br';
    case HrOib = 'hr_oib';
    case HuTin = 'hu_tin';
    case IcNif = 'ic_nif';
    case IdNpwp = 'id_npwp';
    case IlVat = 'il_vat';
    case InGst = 'in_gst';
    case IsVat = 'is_vat';
    case ItCf = 'it_cf';
    case JpCn = 'jp_cn';
    case JpRn = 'jp_rn';
    case JpTrn = 'jp_trn';
    case KePin = 'ke_pin';
    case KgTin = 'kg_tin';
    case KhTin = 'kh_tin';
    case KrBrn = 'kr_brn';
    case KzBin = 'kz_bin';
    case LaTin = 'la_tin';
    case LiUid = 'li_uid';
    case LiVat = 'li_vat';
    case LkVat = 'lk_vat';
    case MaVat = 'ma_vat';
    case MdVat = 'md_vat';
    case MePib = 'me_pib';
    case MkVat = 'mk_vat';
    case MrNif = 'mr_nif';
    case MxRfc = 'mx_rfc';
    case MyFrp = 'my_frp';
    case MyItn = 'my_itn';
    case MySst = 'my_sst';
    case NgTin = 'ng_tin';
    case NoVat = 'no_vat';
    case NoVoec = 'no_voec';
    case NpPan = 'np_pan';
    case NzGst = 'nz_gst';
    case OmVat = 'om_vat';
    case PeRuc = 'pe_ruc';
    case PhTin = 'ph_tin';
    case PlNip = 'pl_nip';
    case PyRuc = 'py_ruc';
    case RoTin = 'ro_tin';
    case RsPib = 'rs_pib';
    case RuInn = 'ru_inn';
    case RuKpp = 'ru_kpp';
    case SaVat = 'sa_vat';
    case SgGst = 'sg_gst';
    case SgUen = 'sg_uen';
    case SiTin = 'si_tin';
    case SnNinea = 'sn_ninea';
    case SrFin = 'sr_fin';
    case SvNit = 'sv_nit';
    case ThVat = 'th_vat';
    case TjTin = 'tj_tin';
    case TrTin = 'tr_tin';
    case TwVat = 'tw_vat';
    case TzVat = 'tz_vat';
    case UaVat = 'ua_vat';
    case UgTin = 'ug_tin';
    case Unknown = 'unknown';
    case UsEin = 'us_ein';
    case UyRuc = 'uy_ruc';
    case UzTin = 'uz_tin';
    case UzVat = 'uz_vat';
    case VeRif = 've_rif';
    case VnTin = 'vn_tin';
    case ZaVat = 'za_vat';
    case ZmTin = 'zm_tin';
    case ZwTin = 'zw_tin';
}
