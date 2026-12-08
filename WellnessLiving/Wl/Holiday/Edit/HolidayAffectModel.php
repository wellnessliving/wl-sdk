<?php

namespace WellnessLiving\Wl\Holiday\Edit;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Lists the clients whose visits a closed day would cancel.
 *
 * The list is the one to choose the clients to inform about the cancellation from, before the closed day is saved by
 * {@link HolidayEditModel}. Nothing is saved.
 *
 * @method WlModelRequest get() Returns the clients whose visits a closed day would cancel.  Lists the clients who have booked or wait-listed visits on the dates of the closed day, to the classes, the events and the services that it cancels, in its location or, for the whole business, in all the locations of the business. Nothing is saved.
 */
class HolidayAffectModel extends WlModelAbstract
{
  /**
   * The classes that the closed day cancels, a list of keys. Taken into account only when
   * {@link HolidayAffectModel::$is_all_class} is `false`.
   *
   * `null` means an empty list.
   *
   * @get get
   * @var string[]|null
   */
  public $a_class = null;

  /**
   * The clients whose visits the closed day would cancel, a list. Each element is an array: 
   *
   * <dl>
   *   <dt>int `i_affect`</dt>
   *   <dd>The number of the visits of the client that the closed day would cancel.</dd>
   * 
   *   <dt>string|null `text_mail`</dt>
   *   <dd>The email address that the client is reached by. `null` if the client has no email address.</dd>
   * 
   *   <dt>string `text_name`</dt>
   *   <dd>The name of the client.</dd>
   * 
   *   <dt>string `text_phone`</dt>
   *   <dd>The phone number that the client is reached by. An empty string if the client has no phone number.</dd>
   * 
   *   <dt>string `uid`</dt>
   *   <dd>The key of the client.
   * </dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_client = [];

  /**
   * The events that the closed day cancels, a list of keys. Taken into account only when
   * {@link HolidayAffectModel::$is_all_event} is `false`.
   *
   * `null` means an empty list.
   *
   * @get get
   * @var string[]|null
   */
  public $a_event = null;

  /**
   * The services that the closed day cancels, a list of keys. Taken into account only when
   * {@link HolidayAffectModel::$is_all_service} is `false`.
   *
   * `null` means an empty list.
   *
   * @get get
   * @var string[]|null
   */
  public $a_service = null;

  /**
   * The last date of the closed day, in the time zone of its location or, for the whole business, of the business.
   * For example `2026-12-31`. Required.
   *
   * @get get
   * @var string|null
   */
  public $dl_end = null;

  /**
   * The first date of the closed day, in the time zone of its location or, for the whole business, of the
   * business. For example `2026-12-24`. Required.
   *
   * @get get
   * @var string|null
   */
  public $dl_start = null;

  /**
   * Whether the closed day cancels all the classes.
   *
   * `true` cancels all the classes, `false` only the ones of {@link HolidayAffectModel::$a_class}. `null` means
   * `false` when {@link HolidayAffectModel::$a_class} is sent, and `true` otherwise.
   *
   * @get get
   * @var bool|null
   */
  public $is_all_class = null;

  /**
   * Whether the closed day cancels all the events.
   *
   * `true` cancels all the events, `false` only the ones of {@link HolidayAffectModel::$a_event}. `null` means
   * `false` when {@link HolidayAffectModel::$a_event} is sent, and `true` otherwise.
   *
   * @get get
   * @var bool|null
   */
  public $is_all_event = null;

  /**
   * Whether the closed day cancels all the services.
   *
   * `true` cancels all the services, `false` only the ones of {@link HolidayAffectModel::$a_service}. `null` means
   * `false` when {@link HolidayAffectModel::$a_service} is sent, and `true` otherwise.
   *
   * @get get
   * @var bool|null
   */
  public $is_all_service = null;

  /**
   * The key of the business of the closed day.
   *
   * @get get
   * @var string
   */
  public $k_business = '';

  /**
   * The key of the location that the closed day closes. `null` or an empty string for a closed day of the whole
   * business.
   *
   * @get get
   * @var string|null
   */
  public $k_location = null;
}

?>