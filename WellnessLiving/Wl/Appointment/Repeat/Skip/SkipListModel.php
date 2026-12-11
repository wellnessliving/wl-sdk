<?php

namespace WellnessLiving\Wl\Appointment\Repeat\Skip;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Appointment\Repeat\RepeatSkipStateEnum;

/**
 * The list of the dates of recurring appointments that were not booked, for the page "Dates not booked".
 *
 * The list holds the rows of one state, the earliest date first, in pages. What is shown and who may see it is the rule of
 * The three counts are the counts of the rows of every state under the filters and the search, so that the
 * tabs of the page show them.
 *
 * Every error is an exception, the answer is never an empty list that stands for an error.
 *
 * It is `@sdk -`: the API is called by the panel of the staff web app of this project only.
 *
 * @method WlModelRequest get() Gives the page of the list.
 */
class SkipListModel extends WlModelAbstract
{
  /**
   * Keys of the locations to keep. Empty for all.
   *
   * @get get
   * @var string[]
   */
  public $a_location = [];

  /**
   * The rows of the page. Every row has the keys:
   *
   * <dl>
   *   <dt>array|null `a_appointment`</dt>
   *   <dd>
   *     For a resolved row, the appointment that books the date: `dtu_date` and `uid_staff`. `null` for the other rows, and
   * for a resolved row whose appointment was deleted.
   *   </dd>
   * 
   *   <dt>string `dtu_date`</dt>
   *   <dd>The date and time of the visit that was not booked, in UTC.</dd>
   * 
   *   <dt>string `dtu_state`</dt>
   *   <dd>When the state was changed, in UTC. An empty string if it was not.</dd>
   * 
   *   <dt>bool `is_series`</dt>
   *   <dd>Whether the whole series stopped.</dd>
   * 
   *   <dt>string `k_appointment_repeat`</dt>
   *   <dd>Key of the series.</dd>
   * 
   *   <dt>string `k_resource`</dt>
   *   <dd>Key of the asset, `0` if none.</dd>
   * 
   *   <dt>string `k_service`</dt>
   *   <dd>Key of the service, `0` if none.</dd>
   * 
   *   <dt>string `k_skip`</dt>
   *   <dd>Key of the row.</dd>
   * 
   *   <dt>string `text_client`</dt>
   *   <dd>Name of the client of the series.</dd>
   * 
   *   <dt>string `text_reason`</dt>
   *   <dd>Why the date was not booked.</dd>
   * 
   *   <dt>string `text_resource`</dt>
   *   <dd>Name of the asset.</dd>
   * 
   *   <dt>string `text_service`</dt>
   *   <dd>Name of the service.</dd>
   * 
   *   <dt>string `text_staff`</dt>
   *   <dd>Name of the staff member of the series.</dd>
   * 
   *   <dt>string `uid_series`</dt>
   *   <dd>Key of the client of the series.</dd>
   * 
   *   <dt>string `uid_staff`</dt>
   *   <dd>Key of the staff member of the series.</dd>
   * 
   *   <dt>string `uid_state`</dt>
   *   <dd>Key of the user who changed the state. An empty string if the state was not changed.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_row = [];

  /**
   * Keys of the services to keep. Empty for all.
   *
   * @get get
   * @var string[]
   */
  public $a_service = [];

  /**
   * Keys of the staff members to keep. Empty for all.
   *
   * @get get
   * @var string[]
   */
  public $a_staff = [];

  /**
   * Number of the rows that the staff dismissed.
   *
   * @get result
   * @var int
   */
  public $i_dismissed = 0;

  /**
   * Number of the rows that need action.
   *
   * @get result
   * @var int
   */
  public $i_need = 0;

  /**
   * The number of the page, from 0.
   *
   * @get get
   * @var int
   */
  public $i_page = 0;

  /**
   * @get get
   * @var int
   */
  public $i_page_size = 25;

  /**
   * Number of the rows that were resolved.
   *
   * @get result
   * @var int
   */
  public $i_resolved = 0;

  /**
   * Number of the rows of the state of the request, which is the number of the pages to make.
   *
   * @get result
   * @var int
   */
  public $i_row = 0;

  /**
   * The state of the rows to give. One of {@link RepeatSkipStateEnum}.
   *
   * @get get
   * @var int
   */
  public $id_state = 1;

  /**
   * `true` to give the rows of the stopped series only.
   *
   * @get get
   * @var bool
   */
  public $is_series = false;

  /**
   * Key of the business.
   *
   * @get get
   * @var string
   */
  public $k_business = '0';

  /**
   * The text to search in the name of the client and in the name of the service. Empty for no search.
   *
   * @get get
   * @var string
   */
  public $text_search = '';
}

?>