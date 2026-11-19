<?php

namespace WellnessLiving\Wl\Classes\ClassList;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Classes\Category\CategoryListModel;
use WellnessLiving\Wl\Classes\Tab\TabSid;

/**
 * List of classes and events.
 *
 * @method WlModelRequest get() Returns list of classes and events in the business.  Used by import and integration tools to enumerate all classes and events offered by a business. In franchise mode, classes from all franchisee locations are included. Results are sorted by title and start date.
 */
class ListModel extends WlModelAbstract
{
  /**
   * List of classes and events.
   *
   * The result may depend on the following flags:
   * * {@link ListModel::$is_enrollment_block_all}
   * * {@link ListModel::$is_enrollment_block_empty}
   *
   * Each element has the following structure:
   *
   * <dl>
   *   <dt>string[] `a_class_tab`</dt>
   *   <dd>
   *     List of class book now tabs, where this class is presented. Each element is class tab key 
   *  or `null` if class is presented in default system tab Classes. Events can also be added in class tabs.
   *   </dd>
   * 
   *   <dt>string[] `a_event_tab`</dt>
   *   <dd>
   *     List of event book now tabs, where this event is presented. Each element is class tab key 
   *   or `null` if event is presented in default system tab Enrollments. Classes cannot be added in event tabs.
   *   </dd>
   * 
   *   <dt>string `dl_end`</dt>
   *   <dd>The ending date of the class/event.
   * Maybe a zero date if the class is ongoing (has no end date).</dd>
   * 
   *   <dt>string `dl_start`</dt>
   *   <dd>The starting date of the class/event.</dd>
   * 
   *   <dt>bool `is_active`</dt>
   *   <dd>Whether class/event is active.</dd>
   * 
   *   <dt>bool `is_event`</dt>
   *   <dd>Define if current element is event.<tt>true</tt> - event, <tt>false</tt> - class.</dd>
   * 
   *   <dt>bool `is_remove`</dt>
   *   <dd>Whether class/event is removed.</dd>
   * 
   *   <dt>string `k_class`</dt>
   *   <dd>Class/event identifier. </dd>
   * 
   *   <dt>string|null `k_classes_category`</dt>
   *   <dd>
   *     Key of the category of the class or event. Classes and events have separate lists of categories, see
   * {@link CategoryListModel}.
   * A class or event that has no category yet is given in the category "Uncategorized" of its business and kind.
   * `null` only for such a class or event while its business has no category "Uncategorized" of that kind yet.
   * 
   *   </dd>
   * 
   *   <dt>string `k_enrollment_block`</dt>
   *   <dd>Event Block ID. </dd>
   * 
   *   <dt>string|null `text_category`</dt>
   *   <dd>
   *     Name of the category of the class or event, in the language of the request, or in the nearest language
   * that has a name. The translated name "Uncategorized" when `k_classes_category` is `null`. `null` if the
   * category has no name in any language: a category always gets a name when it is created, so this is broken
   * data.
   *   </dd>
   * 
   *   <dt>string `text_title`</dt>
   *   <dd>Class/event name.</dd>
   * </dl>
   * @get result
   * @var array[]
   */
  public $a_class;

  /**
   * List of tabs keys.
   * Filtering by Book Now Tab is not supported if {@link ListModel::$is_franchise} is `true`.
   *
   * `null` if no filtering by Book Now Tab is required.
   *
   * @get get
   * @var string[]|null
   */
  public $a_class_tab = null;

  /**
   * Direct booking link parameters.
   *
   * When provided, the event identified by `k_class` is treated as accessed via a direct booking URL.
   * This grants the caller the ability to view and book the event even when it is restricted to direct-link-only access.
   *
   * An empty array when no direct link is used.
   *
   * <dl>
   *   <dt>string `k_class`</dt>
   *   <dd>The class/event key. </dd>
   * </dl>
   * @get get
   * @var array
   */
  public $a_direct_link = [];

  /**
   * ID of book now tab. One of {@link TabSid} constants.
   * Only {@link TabSid::TRAINING} and {@link TabSid::ENROLLMENT} book now tab are supported.
   * Filtering by Book Now Tab is not supported if {@link ListModel::$is_franchise} is `true`.
   *
   * `null` if no filtering by Book Now Tab is required.
   *
   * @get get
   * @var int|null
   */
  public $id_class_tab = null;

  /**
   * Whether all events should be returned from same enrollment block.
   *
   * * <tt>true</tt> to return all events from same enrollment block.
   * * <tt>false</tt> to return only one event from each enrollment block.
   *
   * Only published and non-empty events will be returned for the client.
   * To return empty events, use {@link ListModel::$is_enrollment_block_empty}.
   *
   * For the staff, filtering by publication or emptiness is not applied.
   *
   * @get get
   * @var bool
   */
  public $is_enrollment_block_all = false;

  /**
   * Whether to include events without sessions.
   * An empty event is neither published nor unpublished. It simply has no sessions.
   * Such events can be useful for list filters.
   *
   * Affects clients only.
   * Does not affect staff. Staff always see empty events.
   *
   * Makes sense in conjunction with the flag {@link ListModel::$is_enrollment_block_all}.
   *
   * * <tt>true</tt> to include events without sessions.
   * * <tt>false</tt> to exclude events without sessions.
   *
   * @get get
   * @var bool
   */
  public $is_enrollment_block_empty = false;

  /**
   * Whether to include events in the result.
   *
   * true` to include both classes and events.
   * false` to include only classes.
   *
   * @get get
   * @var bool
   */
  public $is_event_include = true;

  /**
   * Whether to return franchisee-created classes (if business is franchisor).
   * <tt>true</tt> to include franchisee-created classes.
   *
   * @get get
   * @var bool
   */
  public $is_franchise = false;

  /**
   * Business key.
   *
   * @get get
   * @var string
   */
  public $k_business = '';
}

?>