<?php

namespace WellnessLiving\Wl\Sms\A2p;

use WellnessLiving\Core\Sms\A2p\BrandRegistrationStatusSid;
use WellnessLiving\Core\Sms\A2p\CampaignRegistrationStatusSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Status of the A2P 10DLC registration of a business, which a business in the USA needs to send SMS.
 *
 * The status is read as it is stored: the request asks nothing of the SMS service provider and changes nothing.
 *
 * @method WlModelRequest get() Returns the status of the A2P 10DLC registration of the business.  The status is the one stored by the last check of the registration; a request does not ask the SMS service provider for a newer one. The current user must be a staff member of the business who may manage the SMS settings of the business.
 */
class A2pRegistrationStatusModel extends WlModelAbstract
{
  /**
   * Errors of the registration, each one an HTML text.
   *
   * The details of the errors are shown to an administrator of the system alone. Another user gets one message
   * that the application is reviewed, if there are errors. An empty array if the registration has no errors.
   *
   * @get result
   * @var string[]
   */
  public $a_registration_error = [];

  /**
   * Date and time in UTC by which the business must complete the registration.
   *
   * `null` if the business has no such date.
   *
   * @get result
   * @var string|null
   */
  public $dtu_registration_deadline = null;

  /**
   * Status of the registration of the brand of the business. One of {@link BrandRegistrationStatusSid} constants.
   *
   * @get result
   * @var int
   */
  public $id_brand_status = 0;

  /**
   * Status of the registration of the campaign of the business. One of {@link CampaignRegistrationStatusSid}
   * constants.
   *
   * @get result
   * @var int
   */
  public $id_campaign_status = 0;

  /**
   * Status of the registration of the business. One of {@link RegistrationStatusSid} constants.
   *
   * @get result
   * @var int
   */
  public $id_registration_status = 0;

  /**
   * Key of the business whose registration status to return.
   *
   * @get get
   * @var string
   */
  public $k_business = '';
}

?>