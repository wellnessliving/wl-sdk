<?php

namespace WellnessLiving\Wl\Explorer\Reservation;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Visit\WlVisitSid;

/**
 * Returns the reservations that the signed-in client made through the application of Explorer.
 *
 * The list holds the reservations of all the businesses, with the source of each: a program of Explorer or a single
 * class paid in the ordinary way. Upcoming reservations are the booked ones and the ones in a wait list. Past
 * reservations are the attended ones, the ones waiting for confirmation, and the ones that ended with a late cancellation
 *
 * @method WlModelRequest get() Retrieves the reservations that the client made through Explorer.  Returns the upcoming and the past reservations of the signed-in client in all the businesses, ordered by the date of the session, with the source of each one. Used to populate the list of the reservations in the application of Explorer.
 */
class ReservationListModel extends WlModelAbstract
{
  /**
   * Reservations of the client, sorted by the date of the session and then by the key of the visit. Every element has
   * the next keys:
   *
   * <dl>
   *   <dt>string `dtu_date`</dt>
   *   <dd>Date and time of the session in UTC.</dd>
   * 
   *   <dt>int|null `i_rate`</dt>
   *   <dd>
   *     Overall rating from 1 to 5 that the client gave to this visit in a review. `null` for
   * an upcoming reservation and for a visit without a rating.
   *   </dd>
   * 
   *   <dt>int|null `i_spot_filled`</dt>
   *   <dd>Number of clients in the active list of the class. `null` for an appointment.</dd>
   * 
   *   <dt>int `id_source`</dt>
   *   <dd>Source of the reservation, a value of {@link ReservationSourceEnum}.</dd>
   * 
   *   <dt>int `id_visit`</dt>
   *   <dd>Status of the visit, a value of {@link WlVisitSid}.</dd>
   * 
   *   <dt>bool `is_past`</dt>
   *   <dd>`true` if the session has ended, `false` if it is upcoming.</dd>
   * 
   *   <dt>string `k_business`</dt>
   *   <dd>Business where the reservation is made. </dd>
   * 
   *   <dt>string `k_visit`</dt>
   *   <dd>Visit key. </dd>
   * 
   *   <dt>string|null `text_business`</dt>
   *   <dd>Name of the business. `null` if the business has no title.</dd>
   * 
   *   <dt>string|null `text_title`</dt>
   *   <dd>Title of the class or of the service. `null` if it is not known.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_reservation = [];
}

?>