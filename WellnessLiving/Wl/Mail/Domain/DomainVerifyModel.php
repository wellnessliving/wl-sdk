<?php

namespace WellnessLiving\Wl\Mail\Domain;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * API for email domain verification.
 * The domain must be verified before sending emails from it.
 *
 * @method WlModelRequest post() Saves the email domain of the business and returns the DNS records that verify it.  The domain replaces the earlier domain of the business, if there is one. Where another business of the same franchise already has this domain and its verification has not failed, its DNS records and its status are copied; otherwise new records are requested from Amazon SES, and the domain waits for the verification, which is checked in the background. A domain that a business outside the franchise has is refused.
 */
class DomainVerifyModel extends WlModelAbstract
{
  /**
   * DNS records that the person adds at the DNS host of the saved domain, so that the domain is verified. The type,
   * the name and the value of each record are entered as they are given here.
   *
   * Empty if nothing was saved: the domain was to be copied from another business of the same franchise, and that
   * business removed it while the request ran.
   *
   * <dl>
   *   <dt>int `id_status`</dt>
   *   <dd>Verification status of the record. One of {@link DomainVerifyStatusSid} constants.</dd>
   * 
   *   <dt>int `id_token`</dt>
   *   <dd>
   *     Kind of the record. One of {@link DomainTokenTypeSid} constants: the verification of the domain for the
   * `TXT` record, a DKIM key for a `CNAME` record.
   *   </dd>
   * 
   *   <dt>string `text_host`</dt>
   *   <dd>
   *     Name (host) of the record. For example `_amazonses.example.com` for the `TXT` record and
   * `abc123._domainkey.example.com` for a `CNAME` record.
   *   </dd>
   * 
   *   <dt>string `text_type`</dt>
   *   <dd>Type of the DNS record: `TXT` or `CNAME`.</dd>
   * 
   *   <dt>string `text_value`</dt>
   *   <dd>
   *     Value of the record. For example `pmBGN/7MjnfhTKUZ06Enqq1PeGUaOkw8lGhcfwefcHU=` for the `TXT` record and
   * `abc123.dkim.amazonses.com` for a `CNAME` record.
   *   </dd>
   * </dl>
   * @post result
   * @var array[]
   */
  public $a_dns_record = [];

  /**
   * Business key. 
   *
   * @post post
   * @rule value-db {@link \RsBusinessAr}
   * @var string
   */
  public $k_business = '';

  /**
   * Domain name, for example `example.com`.
   *
   * @post post
   * @var string
   */
  public $text_domain = '';
}

?>