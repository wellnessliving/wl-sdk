<?php

namespace WellnessLiving\Wl\Resource\Layout;

use WellnessLiving\WlModelAbstract;
use WellnessLiving\WlModelRequest;
use WellnessLiving\Wl\Resource\Image\ImageIconSid;
use WellnessLiving\Wl\Resource\Image\ImageShapeSid;
use WellnessLiving\Wl\Resource\Image\ImageSid;

/**
 * Displays, creates, edits and deletes an asset layout.
 *
 * @method WlModelRequest delete() Deletes an asset layout.  Deletes the layout {@link \Wl\Resource\Layout\LayoutApi::$k_resource_layout} of the business {@link \Wl\Resource\Layout\LayoutApi::$k_business}. The assets and the custom shapes of the layout stay.
 * @method WlModelRequest get() Returns information about the specified asset layout, including assets and custom shapes.  Returns the full layout configuration including the asset list with positions and images, custom shapes with coordinates and colors, and display settings such as grid dimensions and number visibility. Only the assets of the asset category and of the location of the layout are returned, and only the custom shapes of the business of the location. If {@link \Wl\Resource\Layout\LayoutApi::$k_business} is sent, a layout of another business is refused. The result has every field that POST takes, under the same names.
 * @method WlModelRequest post() Creates or changes an asset layout.  Saves the layout of the asset category {@link \Wl\Resource\Layout\LayoutApi::$k_resource_type} at the location {@link \Wl\Resource\Layout\LayoutApi::$k_location} of the business {@link \Wl\Resource\Layout\LayoutApi::$k_business}: creates it if the category has no layout at the location yet, and changes it otherwise. A field that is not sent keeps its stored value, or takes its default for a new layout. The result of GET may be sent back as it is: it changes nothing. A layout is never deleted by POST: a layout without assets is refused. The key of the saved layout is returned in {@link \Wl\Resource\Layout\LayoutApi::$k_resource_layout}.
 */
class LayoutModel extends WlModelAbstract
{
  /**
   * The list of assets.
   *
   * For POST, the assets to place on the layout, replacing the stored list; `null` to keep the stored list. The keys
   * `a_image` and `s_title` are ignored. Every asset must be of the asset category and at the location of the
   * layout. Its position is `i_cell_x` and `i_cell_y` if the layout is snapped to the grid, `i_left` and `i_top`
   * otherwise. The stored assets that GET does not return, because the asset is inactive or its number is above
   * its quantity, are kept where their position fits the grid mode of the layout, unless the list holds the same
   * asset with the same number. A stored asset that does not exist any more, or is now of another category or at
   * another location, is dropped. The list may not be empty. `s_name` is a text of at most 65535 bytes, and may be
   * absent.
   *
   * Every element contains the following keys:
   *
   * <dl>
   *   <dt>array `a_image`</dt>
   *   <dd>
   *     The asset's appearance information.
   * 
   *     <dl>
   *       <dt>array `a_image`</dt>
   *       <dd>
   *         Image data. 
   *         <dl>
   *           <dt>int `i_height`</dt>
   *           <dd>Actual height of thumbnail image.</dd>
   * 
   *           <dt>int `i_height_src`</dt>
   *           <dd>Height of original image.</dd>
   * 
   *           <dt>int `i_rotate`</dt>
   *           <dd>Angle on which image was rotated compared to the original.</dd>
   * 
   *           <dt>int `i_width`</dt>
   *           <dd>Actual width of thumbnail image.</dd>
   * 
   *           <dt>int `i_width_src`</dt>
   *           <dd>Width of original image.</dd>
   * 
   *           <dt>bool `is-resize`</dt>
   *           <dd>
   *             Whether thumbnail is a resized variant of original image. If `false`, `url-thumbnail`
   * equals `url-view`.
   *           </dd>
   * 
   *           <dt>string `url-view`</dt>
   *           <dd>URL to original image in file storage.</dd>
   * 
   *           <dt>string `url-thumbnail`</dt>
   *           <dd>
   *             URL to resized and rotated image in file storage. If the original is larger than
   * the specified dimensions, a thumbnail is created and its link is returned. Otherwise,
   * the link to the original image is returned here.
   *           </dd>
   *         </dl>
   *       </dd>
   * 
   *       <dt>int `i_angle`</dt>
   *       <dd>Angle of shape rotation. Is set only if `sid_image` equals to `shape`.</dd>
   * 
   *       <dt>int `i_height`</dt>
   *       <dd>Height of image.</dd>
   * 
   *       <dt>int `i_width`</dt>
   *       <dd>Width of image.</dd>
   * 
   *       <dt>bool `is_empty`</dt>
   *       <dd>Whether is empty.</dd>
   * 
   *       <dt>string `k_resource`</dt>
   *       <dd>Resource key.</dd>
   * 
   *       <dt>string `sid_image`</dt>
   *       <dd>Image kind. String representation of one of {@link ImageSid} constants.</dd>
   * 
   *       <dt>string `sid_image_icon`</dt>
   *       <dd>
   *         Icon name. String representation of one of {@link ImageIconSid} constants.
   * Is set only if `sid_image` equals to `image`.
   *       </dd>
   * 
   *       <dt>string `sid_image_shape`</dt>
   *       <dd>
   *         Shape name. String representation of one of {@link ImageShapeSid} constants.
   * Is set only if `sid_image` equals to `shape`.
   *       </dd>
   * 
   *       <dt>string `url`</dt>
   *       <dd>Path to image. </dd>
   *     </dl>
   *   </dd>
   * 
   *   <dt>int `i_cell_x`</dt>
   *   <dd>The vertical cell number. Not empty if assets are snapped to grid.</dd>
   * 
   *   <dt>int `i_cell_y`</dt>
   *   <dd>The horizontal cell number. Not empty if assets are snapped to grid.</dd>
   * 
   *   <dt>int `i_left`</dt>
   *   <dd>The horizontal offset in pixels. Not empty if assets aren't snapped to grid.</dd>
   * 
   *   <dt>int `i_top`</dt>
   *   <dd>The vertical offset in pixels. Not empty if assets aren't snapped to grid.</dd>
   * 
   *   <dt>int `i_index`</dt>
   *   <dd>Asset number.</dd>
   * 
   *   <dt>string `k_resource`</dt>
   *   <dd>The asset key. </dd>
   * 
   *   <dt>string `s_name`</dt>
   *   <dd>Asset name.</dd>
   * 
   *   <dt>string `s_title`</dt>
   *   <dd>The asset title.</dd>
   * </dl>
   * @get result
   * @post post
   * @var array[]
   */
  public $a_resource;

  /**
   * A list of custom shapes.
   *
   * For POST, the custom shapes to place on the layout, replacing the stored list; `null` to keep the stored list,
   * without the shapes that were deleted since. Every shape must be of the business {@link LayoutModel::$k_business},
   * and `f_height`, `f_width`, `i_left`, `i_radius` and `i_top` must be numbers. The other keys are ignored.
   *
   * Every element is an array with the following keys:
   *
   * <dl>
   *   <dt>float `f_height`</dt>
   *   <dd>The height for the shape {@link LayoutShapeSid::RECTANGLE}. Empty for other shapes.</dd>
   * 
   *   <dt>float `f_width`</dt>
   *   <dd>The width for the shape {@link LayoutShapeSid::RECTANGLE}. Empty for other shapes.</dd>
   * 
   *   <dt>int `i_degree_from`</dt>
   *   <dd>The start angle for the shape {@link LayoutShapeSid::PIE}. Empty for other shapes.</dd>
   * 
   *   <dt>int `i_degree_to`</dt>
   *   <dd>The start angle for shape {@link LayoutShapeSid::PIE}. Empty for other shapes.</dd>
   * 
   *   <dt>int `i_left`</dt>
   *   <dd>The position of the shape by horizontal axis.</dd>
   * 
   *   <dt>int `i_radius`</dt>
   *   <dd>
   *     The radius for shapes {@link LayoutShapeSid::PIE} and
   * {@link LayoutShapeSid::CIRCLE}. Empty for other shapes.
   *   </dd>
   * 
   *   <dt>int `i_top`</dt>
   *   <dd>The position of the shape by vertical axis.</dd>
   * 
   *   <dt>int `id_resource_layout_shape`</dt>
   *   <dd>The shape type ID. One of the {@link LayoutShapeSid} constants.</dd>
   * 
   *   <dt>string `k_resource_layout_shape`</dt>
   *   <dd>The shape key. </dd>
   * 
   *   <dt>string `s_color_background`</dt>
   *   <dd>The shape's background color.</dd>
   * 
   *   <dt>string `s_color_foreground`</dt>
   *   <dd>The shape's foreground color.</dd>
   * 
   *   <dt>string `s_text`</dt>
   *   <dd>The shape's title.</dd>
   * </dl>
   * @get result
   * @post post
   * @var array[]
   */
  public $a_shape_custom;

  /**
   * A list of shapes and icons.
   *
   * For POST, the shapes and icons to place on the layout, replacing the stored list; `null` to keep the stored
   * list. Their position is `i_cell_x` and `i_cell_y` if the layout is snapped to the grid, `i_left` and `i_top`
   * otherwise. Other keys are ignored.
   *
   * Every element is an array with the following keys:
   *
   * <dl>
   *   <dt>int `i_cell_x`</dt>
   *   <dd>The cell number, positioned by the horizontal axis. Empty if grid is turned off.</dd>
   * 
   *   <dt>int `i_cell_y`</dt>
   *   <dd>The cell number, positioned by the vertical axis. Empty if grid is turned off.</dd>
   * 
   *   <dt>int `i_left`</dt>
   *   <dd>The horizontal position in pixels. Empty if grid is turned on.</dd>
   * 
   *   <dt>int `i_top`</dt>
   *   <dd>The vertical position in pixels. Empty if grid is turned on.</dd>
   * 
   *   <dt>int `id_shape_icon`</dt>
   *   <dd>The icon ID. One of the {@link ImageIconSid} constants.</dd>
   * </dl>
   * @get result
   * @post post
   * @var array[]
   */
  public $a_shape_icon;

  /**
   * The ratio of the width of the layout to its height.
   *
   * For GET, `null` if the layout has no ratio stored.
   * For POST, `null` to keep the stored ratio, or `1` for a new layout.
   *
   * @get result
   * @post post
   * @var float|null
   */
  public $f_resolution = null;

  /**
   * The grid size.
   *
   * For POST, from 1 to 100; is used if snap to grid is enabled. `null` to keep the stored size.
   *
   * @get result
   * @post post
   * @var int
   */
  public $i_grid;

  /**
   * The size of the elements of the layout.
   *
   * For POST, `null` to keep the stored size, or {@link LayoutItemSizeSid::MEDIUM} for a new layout.
   *
   * @get result
   * @post post
   * @var int|null
   * @see LayoutItemSizeSid
   */
  public $id_resource_layout_item_size = null;

  /**
   * This will be `true` if snap to grid is enabled. Otherwise, this will be `false`.
   *
   * For POST, `null` to keep the stored value, or `false` for a new layout.
   *
   * @get result
   * @post post
   * @var bool
   */
  public $is_grid;

  /**
   * The key of the business.
   *
   * For GET, the business to which the location of the layout must belong: a layout of another business is
   * refused. `null` not to check it.
   * For POST and DELETE, the business whose layout is written; required. The current user must have the access to
   * edit the assets of this business.
   *
   * @delete get
   * @get get
   * @post get
   * @var string|null
   */
  public $k_business = null;

  /**
   * The key of the location of the layout.
   *
   * For POST, required: the location of the business {@link LayoutModel::$k_business}. A category has one layout at
   * a location, so POST changes the layout of the category and the location if there is one, and creates it
   * otherwise.
   *
   * @get result
   * @post post
   * @var string|null
   */
  public $k_location = null;

  /**
   * The key of the layout.
   *
   * For GET and DELETE, the layout to show or to delete.
   * For POST, the result: the layout that was created or changed.
   *
   * @delete get
   * @get get
   * @post result
   * @var string
   */
  public $k_resource_layout = '0';

  /**
   * The key of the asset category.
   *
   * For POST, required: the asset category of the business {@link LayoutModel::$k_business}.
   *
   * @get result
   * @post post
   * @var string
   */
  public $k_resource_type;

  /**
   * The color for active assets. Hex encoding with prefix `#`.
   *
   * For POST, `null` to keep the stored color, or `#1763B2` for a new layout.
   *
   * @get result
   * @post post
   * @var string
   */
  public $s_color_active;

  /**
   * This will be `true` if asset names are displayed. Otherwise, this will be `false`.
   *
   * For POST, `null` to keep the stored value, or `true` for a new layout.
   *
   * @get result
   * @post post
   * @var bool
   */
  public $show_name;

  /**
   * This will be `true` if asset numbers are displayed. Otherwise, this will be `false`.
   *
   * For POST, `null` to keep the stored value, or `true` for a new layout.
   *
   * @get result
   * @post post
   * @var bool
   */
  public $show_number;
}

?>