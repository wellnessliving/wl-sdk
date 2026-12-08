<?php

namespace WellnessLiving\Wl\Video;

use WellnessLiving\Core\Sid\YesNoSid;
use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;

/**
 * Returns a list of video categories.
 *
 * @method WlModelRequest delete() Deletes the specified video.  Permanently removes the video, its localized CMS records, and all category associations from the business library. Also deletes the video file and thumbnail from storage. Requires backend access with the video library management privilege.
 * @method WlModelRequest get() Returns the data for the specified video.  Returns detailed information about a single video, including title, description, duration, categories, tags, difficulty level, assigned staff, virtual session settings, and playback progress for the current user. In frontend mode, access is restricted to videos the current user is allowed to watch based on their membership and login type.
 * @method WlModelRequest post() Creates or updates a video for the specified business.  Saves a video record with its title, description, categories, tags, difficulty level, staff assignments, and access settings. When no video key is provided, a new record is created; otherwise the existing record is updated. Requires backend access with the video library management privilege and an active video subscription.  On an edit, a field that is not sent keeps its stored value, and the checks run on the values that are saved. An empty string clears a scalar field: the publish dates, the description, the calories (to `0`) and the level (to all levels). A list is cleared by an empty list: `name[]=` in a form or `[]` in JSON; empty items of a list are ignored. The categories and the name cannot be cleared, and an empty embed code keeps the stored one.  The error codes: a missing name on a create is `title-empty`; a name shorter than 3 characters is `value-too-short`; a name or a description that is too long is `value-too-long` (`value-byte-too-long` for a name longer than 255 bytes); a missing or empty list of the categories is `category-empty`; a negative number of calories is `rule-value-min`. An edit that sends the description without the name is refused with `title-empty` when the video has no name in the language of the request.
 * @method WlModelRequest put() Validates video embed code.  Checks that the provided embed snippet conforms to the supported embed code format. Throws if the snippet is malformed or uses an unsupported source. Call this before saving to give the user an immediate validation error without persisting the video record.
 */
class VideoElementModel extends WlModelAbstract
{
  /**
   * The keys of the locations where this video is available.
   *
   * In POST requests, on an edit the stored locations are kept if this field is not sent. To remove all the
   * locations, send an empty list (`a_location[]=` or `[]` in JSON). Empty items of the list are ignored.
   *
   * @get result
   * @post post
   * @var string[]
   */
  public $a_location;

  /**
   * The legacy staff keys associated with the video.
   *
   * For GET requests, this field is populated only for applications listed in
   * {@link \Wl\Video\VideoElementApi::APPS_USE_OLD_K_STAFF}; otherwise it is not returned.
   * For POST requests, applications outside the allow-list must use {@link VideoElementModel::$a_staff_uid}.
   *
   * @get result
   * @post post
   * @var string[]
   * @deprecated This property will be removed in the future. Use {@link VideoElementModel::$a_staff_uid} instead.
   */
  public $a_staff = [];

  /**
   * A list of staff members associated with the video. Every item has the following structure:
   *
   * <dl>
   *   <dt>string `k_staff`</dt>
   *   <dd>
   *     <b>Deprecated</b> The optional staff member key returned only to legacy applications. 
   *   </dd>
   * 
   *   <dt>string `text_name`</dt>
   *   <dd>The staff member's full name.</dd>
   * 
   *   <dt>string `uid_staff`</dt>
   *   <dd>The staff user ID. </dd>
   * </dl>
   * @get result
   * @var array
   */
  public $a_staff_info = [];

  /**
   * The user IDs of the staff members who are on the video (authoritative list for who is assigned to the video).
   * Use this field instead of {@link VideoElementModel::$a_staff} in POST requests.
   *
   * In POST requests, on an edit the stored staff members are kept if neither this field nor
   * {@link VideoElementModel::$a_staff} is sent. To remove all the staff members, send an empty list
   * (`a_staff_uid[]=` or `[]` in JSON). Empty items of the list are ignored.
   * This will be `null` in a POST request that does not send this field.
   *
   * @get result
   * @post post
   * @var string[]|null
   */
  public $a_staff_uid = null;

  /**
   * The video category keys where this video can be found.
   *
   * In POST requests, at least one category is required: on a create this field must be sent, on an edit the stored
   * categories are kept if this field is not sent. The list cannot be cleared. Empty items of the list are ignored.
   *
   * @get result
   * @post post
   * @var string[]
   */
  public $a_video_category;

  /**
   * The video tag keys.
   *
   * In POST requests, on an edit the stored tags are kept if this field is not sent. To remove all the tags, send an
   * empty list (`a_video_tag[]=` or `[]` in JSON). Empty items of the list are ignored.
   *
   * @get result
   * @post post
   * @var string[]
   */
  public $a_video_tag;

  /**
   * The date and time when the video was published.
   *
   * This will be `null` if the published date is not set yet.
   *
   * In POST requests, on an edit the stored date is kept if this field is not sent. An empty string clears the date.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $dtl_publish;

  /**
   * The date and time when the video was unpublished.
   *
   * This will be `null` if the unpublished date is not set yet.
   *
   * In POST requests, on an edit the stored date is kept if this field is not sent. An empty string clears the date.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $dtl_unpublish;

  /**
   * The date when the video was uploaded.
   *
   * @get result
   * @var string
   */
  public $dtl_upload;

  /**
   * Video file.
   *
   * @post post
   * @var array
   */
  public $file_video;

  /**
   * The video embed code.
   *
   * In POST requests, on an edit the stored embed code is kept if this field is not sent or is an empty string.
   *
   * @get result
   * @post post
   * @put post
   * @var string
   */
  public $html_embed = '';

  /**
   * The count of burned calories associated with the video.
   *
   * In POST requests, it may not be negative. On an edit the stored count is kept if this field is not sent, and
   * on a create it is `0`. An empty string sets `0`.
   * This will be `null` in a POST request that does not send this field.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $i_calorie = null;

  /**
   * The current time as a percentage of the video duration at which the user is at in the video.
   *
   * @get result
   * @var int
   */
  public $i_current_percent;

  /**
   * The current time in seconds at which the user is at in the video.
   *
   * @get result
   * @var int
   */
  public $i_current_time;

  /**
   * The video duration in seconds.
   *
   * @get result
   * @post post
   * @var int
   */
  public $i_duration;

  /**
   * The size of the uploaded file.
   *
   * If the file will be uploaded in parts, its size will be set.
   *
   * @post post
   * @var int
   */
  public $i_file_upload_size = '';

  /**
   * The number of video views.
   *
   * @get result
   * @var int
   */
  public $i_watch;

  /**
   * Embedded video source.
   * One of {@link VideoEmbedSourceSid} constants.
   *
   * `null` if video is uploaded.
   *
   * @get result
   * @put result
   * @var int|null
   */
  public $id_embed_source = null;

  /**
   * {@link YesNoSid::NO} if the video is available in all locations.
   * {@link YesNoSid::YES} if the video is available only in certain locations.
   *
   * In POST requests, on an edit the stored value is kept if this field is not sent.
   *
   * @get result
   * @post post
   * @var int
   * @see YesNoSid
   */
  public $id_location_select;

  /**
   * Source of the video.
   *
   * One of {@link VideoSourceSid} constants.
   *
   * In POST requests, on an edit the stored source is kept if this field is not sent, and on a create it is
   * {@link VideoSourceSid::UPLOAD}.
   * This will be `null` in a POST request that does not send this field, and in a GET request for a video whose
   * source is not stored.
   *
   * @get result
   * @post post
   * @var int|null
   */
  public $id_source = null;

  /**
   * If `true`, the API is being used from backend. Otherwise, this will be `false`.
   *
   * @delete get
   * @get get
   * @post get
   * @var bool
   */
  public $is_backend = false;

  /**
   * If `true`, the calorie count will be displayed on the video.
   * If `false`, the calorie count will be hidden on the video.
   *
   * In POST requests, on an edit the stored value is kept if this field is not sent.
   *
   * @get result
   * @post post
   * @var bool
   */
  public $is_calorie;

  /**
   * If `true`, the video is converted.
   * If `false`, the video isn't converted.
   *
   * @get result
   * @post get
   * @var bool
   */
  public $is_converted;

  /**
   * If `true`, the video is published. Otherwise, this will be `false`.
   *
   * @get result
   * @var bool
   */
  public $is_published;

  /**
   * If `true`, the video level for the video is enabled.
   * If `false`, the video level for the video is disabled.
   *
   * In POST requests, on an edit the stored value is kept if this field is not sent.
   *
   * @get result
   * @post post
   * @var bool
   */
  public $is_video_level;

  /**
   * Video.js media player initialization parameters in JSON format.
   *
   * Usage example:
   *      <script>
   *          videojs($('video'), {
   *              "techOrder": ["Vimeo"],
   *              "sources": [
   *                  {"type": "video/vimeo", "src": "https://vimeo.com/123456789"}
   *              ]
   *          });
   *      </script>
   *
   * @get result
   * @put result
   * @var string
   */
  public $json_setup = '';

  /**
   * The business key.
   *
   * @delete get
   * @get get
   * @post get
   * @var string
   */
  public $k_business;

  /**
   * The video key.
   *
   * *Be careful, when use this property in code, use {@link VideoElementModel::$k_video_binary} instead.*
   * In this property can be key in next format:
   * * [Deprecated] String key in old format. 
   * * String key in new format. 
   *
   * @delete get
   * @get get
   * @post get,result
   * @var string
   */
  public $k_video;

  /**
   * The binary string video key.
   *
   * @get result
   * @var string
   */
  public $k_video_binary;

  /**
   * The video category primary key.
   *
   * In POST requests, it must be one of {@link VideoElementModel::$a_video_category}. On an edit the stored primary
   * category is kept if this field is not sent.
   *
   * @get result
   * @post post
   * @var string
   */
  public $k_video_category_primary;

  /**
   * The video level key.
   * This will be `0` if `All Levels` is selected.
   *
   * In POST requests, on an edit the stored level is kept if this field is not sent. `0` or an empty string selects
   * `All Levels`.
   *
   * @get result
   * @post post
   * @var string
   */
  public $k_video_level;

  /**
   * The action that must be performed to the video thumbnail image.
   *
   * @post post
   * @var string
   */
  public $s_command = '';

  /**
   * ID of the uploaded file.
   * If the file will be uploaded in parts, upload ID will be set.
   *
   * In this case, the file will not be uploaded to this API.
   *
   * @post post
   * @var string
   */
  public $s_file_upload_id = '';

  /**
   * The real name of the uploaded file.
   *
   * If the file will be uploaded in parts, its name will be set.
   *
   * In this case, the file won't be uploaded to this API and the POST method won't
   * return the result.
   *
   * @post post
   * @var string
   */
  public $s_file_upload_name = '';

  /**
   * The string representation of the video's key.
   *
   * This will be `null` if the video doesn't have a thumbnail image.
   *
   * @get result
   * @var string|null
   */
  public $s_preview_video_key;

  /**
   * The video thumbnail.
   *
   * @post post
   * @var string
   */
  public $s_thumbnail;

  /**
   * If `false`, the calorie count for videos is hidden. Otherwise, this will be `true`.
   *
   * @get result
   * @var bool
   */
  public $show_calorie;

  /**
   * If `false`, video levels are hidden. Otherwise, this will be `true`.
   *
   * @get result
   * @var bool
   */
  public $show_level;

  /**
   * If `false`, the number of views for videos is hidden. Otherwise, this will be `true`.
   *
   * @get result
   * @var bool
   */
  public $show_view;

  /**
   * The video level name.
   *
   * @get result
   * @var string
   */
  public $text_level_title;

  /**
   * The video name.
   *
   * In POST requests, it is trimmed and must be 3 to 255 characters long and at most 255 bytes long in UTF-8. It is
   * required on a create. On an edit the stored name is kept if this field is not sent, and it cannot be cleared.
   * This will be `null` in a POST request that does not send this field, and in a GET request for a video that has
   * no name in any language.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $text_title = null;

  /**
   * The URL of the video thumbnail.
   *
   * @get result
   * @var string
   */
  public $url_thumbnail;

  /**
   * The URL of the video file.
   *
   * This URL return with domain which you use when you call this API.
   * In case when you make request to local domain and video is
   * {@link VideoElementModel::$is_converted} links in file will have global domain and for correct
   * work you must replace global domain to local.
   *
   * Example for `videojs` player you can override method `beforeRequest`: <code>
   *  videojs.Vhs.xhr.beforeRequest = function(options)
   *  {
   *    if (options.uri.startsWith('https://www.'))
   *    {
   *      options.uri = options.uri.replace('https://www.', 'https://us.');
   *    }
   *    return options;
   *  }
   * </code>
   *
   * @get result
   * @var string|null
   */
  public $url_video;

  /**
   * The direct URL of the video.
   *
   * @get result
   * @var string
   */
  public $url_video_direct;

  /**
   * The direct URL of the video for iframe.
   *
   * @get result
   * @var string
   */
  public $url_video_frame;

  /**
   * The video description.
   *
   * On an edit
   * the stored description is kept if this field is not sent, and on a create it is empty. An empty string clears
   * the description.
   * This will be `null` in a POST request that does not send this field, and in a GET request for a video that has
   * no name in any language.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $xml_description = null;
}

?>