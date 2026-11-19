<?php

namespace WellnessLiving\Wl\Classes\Period\Add;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * List of events in which the current user can schedule a new instance from the Schedule tab.
 *
 * @link https://wellnessliving.atlassian.net/browse/WL-92180
 *
 * @method WlModelRequest get() Returns list of events in which the current user can schedule a new instance.  Used by the "Schedule event" dialog of the Schedule tab. Only active events are listed, one entry for each enrollment block. "Manage events" is not required, but the user must be able to schedule future events.
 */
class EventListModel extends WlModelAbstract
{
  /**
   * List of events sorted by title. One entry for each enrollment block.
   *
   * Each element has the following structure:
   *
   * <dl>
   *   <dt>string `k_class`</dt>
   *   <dd>Key of the event instance which represents the enrollment block.
   * </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Title of the event.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_event = [];

  /**
   * Business key.
   *
   * @get get
   * @var string
   */
  public $k_business = '';
}

?>