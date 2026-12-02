<?php

namespace WellnessLiving\Wl\Mail\Domain;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * API that returns the domain verification status for a business.
 *
 * @see DomainVerifyStatusSid
 *
 * @method WlModelRequest get() Returns the domain verification status for the business.  The current user must have access to the backend of the business. The DNS records of the domain are returned only to a user who may edit the email settings of the business; the other users get the status and the reply-to address alone.
 */
class MailDomainStatusModel extends WlModelAbstract
{
  /**
   * DNS records that the person adds at the DNS host of the email domain of the business, so that the domain is
   * verified, each with its current verification status. The type, the name and the value of each record are
   * entered as they are given here.
   *
   * Empty if the business has no email domain, or if the current user may not edit the email settings of the
   * business ({@link MailDomainStatusModel::$is_domain_settings_access} is `false`).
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
   * @get result
   * @var array[]
   */
  public $a_dns_record = [];

  /**
   * Indicates if the current user has access to Setup > Business > Email Settings.
   * `true` if the user may follow the domain verification link.
   * `false` if the user should be directed to ask an administrator instead.
   *
   * @get result
   * @var bool
   */
  public $is_domain_settings_access = false;

  /**
   * Indicates if the business email domain is verified.
   * `true` if the domain is configured and its status is {@link DomainVerifyStatusSid::SUCCESS}.
   *
   * @get result
   * @var bool
   */
  public $is_domain_verified = false;

  /**
   * Business key. 
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * Reply-to email address emails of this business are answered to.
   *
   * The address built from the verified email domain when the business has one, because a verified
   * domain takes over the reply-to address: Setup > Business > Email Settings then shows the domain
   * address instead of the business reply-to field. The business reply-to setting otherwise.
   *
   * Empty if the business has neither on file.
   *
   * @get result
   * @var string
   */
  public $text_mail_reply = '';
}

?>