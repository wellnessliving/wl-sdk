<?php

namespace WellnessLiving\Wl\Appointment\Phone;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Returns and changes the phone number of a Phone Call appointment.
 *
 * Without a visit, returns the default number for a future booking of a client.
 *
 * @method WlModelRequest get() Returns the number of the visit or the default number for a future booking.  The number of a visit is shown like the phone of the client: to the client of the visit, to the user who booked it, to a WellnessLiving admin with the privilege `rs.appointment.edit` and to staff of the business with the {@link \Wl\Privilege\PrivilegeSid::PROFILE_DETAIL} privilege. The default number for a future booking is available to a user with the {@link \Wl\Privilege\PrivilegeSid::PROFILE_DETAIL} privilege for the client. The number is returned in the international E.164 format.
 * @method WlModelRequest put() Changes the number of the visit.  The number may be changed by the client of the visit and by the user who booked it, also if they are staff of the business (active or former), by a WellnessLiving admin with the privilege `rs.appointment.edit`, and by any other active staff member only for their own appointment and with the privilege to schedule future appointments. The number of a cancelled visit may not be changed. After the appointment has started, only a WellnessLiving admin and staff who may change the number as staff may change it; the client and the user who booked may not. The pencil to change the number in the client profile is shown by the same rule. Returns the saved number in the international E.164 format.
 */
class PhoneModel extends WlModelAbstract
{
  /**
   * Business key.
   *
   * @get get
   * @put get
   * @var string
   */
  public $k_business = '0';

  /**
   * Visit key.
   *
   * Empty in a GET request means the default number for a future booking.
   *
   * @get get
   * @put get
   * @var string
   */
  public $k_visit = '';

  /**
   * The phone number.
   *
   * In a PUT request, the number in any format. In results, the number in the standard form.
   * `null` if there is no number or the booking is not a Phone Call.
   *
   * @get result
   * @put post,result
   * @var string|null
   */
  public $text_phone = null;

  /**
   * Key of the client of a future booking. Used only when `k_visit` is empty.
   *
   * @get get
   * @var string
   */
  public $uid = '';
}

?>