<?php

namespace WellnessLiving\Wl\Appointment\Repeat\End;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Set end date of recurring appointment series: the preview of what a date does to the series (`GET`), and the save of the date
 * (`POST`).
 *
 * The staff member needs the access to the business and the privilege "Scheduling future appointments services". The right to
 * book the dates after the last booked session is the privilege "Book recurring visits unpaid" of the staff member, it is read
 * here and is not an input.
 *
 * Every series of the request must be a series of the business of the request, else the request is wrong (the assert
 *
 * The result `a_
 *
 * It is `@sdk -`: the API is called by the panel of the staff web app of this project only, no outside client (the SDKs, the
 * mobile apps) uses it, so it is closed to the SDK until one needs it.
 *
 * @method WlModelRequest get() Shows what the end date would do to every series. Changes nothing.
 * @method WlModelRequest post() Saves the end date of every series. A series that can not get the date is not changed and is in the result with the reason.
 */
class EndModel extends WlModelAbstract
{
  /**
   * Keys of the series.
   *
   * @get get
   * @post get
   * @var string[]
   */
  public $a_appointment_repeat = [];

  /**
   * For every series the result of the preview (`GET`) or of the save (`POST`), in the order of the keys.
   *
   * @get result
   * @post result
   * @var array[]
   */
  public $a_series = [];

  /**
   * The end date, `Y-m-d`, in the time zone of the location of each series.
   *
   * @get get
   * @post get
   * @var string
   */
  public $dl_end = '';

  /**
   * Key of the business.
   *
   * @get get
   * @post get
   * @var string
   */
  public $k_business = '0';
}

?>