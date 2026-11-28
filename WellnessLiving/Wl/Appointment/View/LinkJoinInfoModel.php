<?php

namespace WellnessLiving\Wl\Appointment\View;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Returns the join link of a non-integrated virtual appointment.
 *
 * A non-integrated virtual service has no connection to a provider of video meetings, so the staff enter the join link
 * of each appointment by hand. This endpoint returns that link to the staff who may edit the appointment, so that they
 * can see, copy and change it.
 *
 * @method WlModelRequest get() Returns the join link of a non-integrated virtual appointment.  Works for the staff who may edit the appointment. The link is the one entered for the appointment by hand; an empty string is returned when no link was entered, when the appointment is not for a service, or when the virtual provider of the service is not non-integrated.
 */
class LinkJoinInfoModel extends WlModelAbstract
{
  /**
   * Key of the appointment.
   *
   * @get get
   * @var string
   */
  public $k_appointment = '';

  /**
   * Key of the business to which the appointment belongs.
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * Join link entered for the appointment, for example `https://example.com/join/123`.
   *
   * An empty string when no link was entered, when the appointment is not for a service, or when the virtual
   * provider of the service is not non-integrated.
   *
   * @get result
   * @var string
   */
  public $url_join = '';
}

?>