**************************************************************************************************
CHANGELOG
**************************************************************************************************

4.3.16 26-12-30
- Builder Extension API (v1) introduced for extending builder functionalities through custom plugins

4.3.15 26-12-28
- Security: rate limiting per IP/post for the public counter AJAX actions (post_like: 3/hour, download_count and
  previsualization_count: 10/10 min). Over-limit requests return HTTP 429 ("Too many requests.").
  Limits, window and IP are adjustable with the filters mv23_counter_rate_limit, mv23_counter_rate_limit_window
  and mv23_counter_rate_limit_ip (use the latter behind a proxy/CDN, since only REMOTE_ADDR is trusted by default)

4.3.14 26-12-16
- Security: get_component_view AJAX endpoint now requires a valid nonce and the edit_posts capability
- Security: filters_to_apply restricted to an allow-list (filter mv23_builder_allowed_preview_filters) with sanitized values
- Security: Templates Library AJAX actions (save, gallery, item actions) now require nonce and capability; 
  item actions only affect templates_library posts; thumbnail upload restricted to validated png/jpg/webp images; 
  add-thumbnail validates the attachment
- Security (AJAX audits): 
  - Theme Options import now requires manage_options and only writes the theme option keys (previously any WordPress option)
  - Header/Footer "activate" admin actions require nonce, manage_options and the right post type
  - Admin actions (?action=...) requested by visitors or subscribers now return 403 instead of a redirect to login/home
  - Reusable Section component only renders published reusable_section posts
  - Page::the_content() accepts an optional post type allow-list (used for megamenu, single/archive templates); REST no longer appends builder content to password-protected posts
  - Map component: info window content sanitized with wp_kses_post and marker data attributes escaped/cast (XSS)
  - Builder components hardening (XSS): html_tag whitelist, invalid/on* attribute names dropped and href/src escaped with esc_url in the attribute generator; Actions links escaped; escaped output in Button, Heading, Icon_Box, Accordion_Button, Icon_and_Text, Carousel, Gallery, Listing, Video, Social_Share, Post_Title, Woo_Breadcrumbs and listing filters; compiled <style> output stripped of tags (page, header, footer, offcanvas)
  - load_posts only lists post statuses the user can manage (drafts/private no longer exposed) and sanitizes the postcard template slug
  - Migrator AJAX handlers require manage_options; Ultimate Fields AJAX actions require edit_posts
  - Subscribe-to-continue cookie is now signed (HMAC); secure download requires an active subscription and only serves files linked to a post

4.3.13 26-11-28
- Added preserve_value_when_hidden() for complex fields with device switcher

4.3.12 26-11-27
- Fix theme navbar initialization issue when menu is not present
- Add timeout before initializing the stycky header on builder canvas
- Increased z-index for repeater group context menu to prevent it from being hidden behind other elements
- Toggle group types visibility for posttype changes in listing component
- App.js updated:
  - **Layer Manager**: Component layer names can now be edited inline with the rename button; 
    Enter or blur saves the name, while Escape cancels.
- Fixed issue with empty containers, columns, editable areas, and Woo product wrappers not having proper padding

4.3.11 26-11-25
- Filter out invalid term objects in the megamenu generation
- Added heading style 12 with top line highlight
- Added support for deregistering global styles in the Classic Editor integration

4.3.10 26-11-24
- Improved components-wrapper to highlight just when empty or has no styles applied
- UF lib updated: Replaced get_class() with __CLASS__ for compatibility with php 8.5

4.3.9 26-11-23
- Updated Slider component to support navContainer attribute
- Slider settings support `progress_container`, a CSS selector for an existing wrapper whose first
  child is the progress bar. Enable autoplay and style the wrapper and child as desired; the child
  width advances from 0% to 100% over each autoplay timeout and resets when autoplay stops.
  Navigation restarts a running autoplay; an explicitly paused autoplay remains paused.
- Local modifications to `src/js/libs/tiny-slider.js` for the progress bar:
  - Added the non-standard `onAutoplayTimer(running, timeout)` option. It is called when the autoplay
    timer starts, on each interval, and when it stops; `timeout` is in milliseconds. The progress
    helper in `src/js/functions/create-tns-slider.js` uses it to update the bar.
  - With this callback configured, navigation clicks and keyboard interaction restart a running
    autoplay instead of leaving it stopped. Explicit, hover and visibility pauses are respected.
  - With this callback configured, ending a drag resumes autoplay only if the drag paused it and
    no explicit, hover or visibility pause is active. Mouse leave alone does not resume a pause.
  - Destroying an animating slider stops the timer through `stopAutoplayTimer()` so the callback
    can reset the progress bar.
  These changes are not part of upstream Tiny Slider. Reapply and verify them when updating the
  library, then run `gulp js` from `src` to rebuild `assets/js/scripts.js`.

4.3.8 26-11-19
- Updated components-wrapper to highlight just when empty or has no styles applied

4.3.7 26-11-06
- Actions_Control field updated to ensure no values are saved for this field type

4.3.6 26-11-05
- Deleted empty common settings array entries on save
- Deleted all keys ending with "*_prepared" from component datastore on save
- Fixed file preview on popup containers

4.3.5 26-11-04
- Updated translations for new components and features
- Moved hooks handling from hooks_settings to settings in the Template Engine

4.3.4 26-11-03
- Image component updated to include 'component' class
- Removed 'component' class from Row component
- Fixed issue with file preview component not using the correct color variable for its background

4.3.3 26-10-31
- Cache handling implementation for async components
- App.js updated:
  **Custom CSS Editor bugfix**: Pasted CSS was lost when switching components before the debounce fired. 
  Pending edits now keep their own target component/device and are flushed immediately on select, 
  deselect, device change and editor blur.
  
  **Style Manager accordion behavior**: Added option to choose between closing other sections 
  when one is opened or keeping multiple sections open simultaneously.
- Listing_Data_Provider now defaults to an empty array for manual posts if none are provided, preventing errors when no posts are selected.
- Counter component updated to support decimal values for the number field
- Fix save template system to correctly handle state (hover, active, etc) rules

4.3.2 26-10-30
- Improved handling of WooCommerce product on single template pages
- Improved handling of WooCommerce archive pages
- Removed support for shop_header_sidebar
- Custom fields reorganized on archive and single template cpt for better usability
- Added component for handling WooCommerce postcard elements
- Added component for handling WooCommerce product attributes
- Hide WooCommerce breadcrumbs and notices on single template builder ui
- Use WordPress jQuery version instead of a custom one
  Replace `$()` with `jQuery()` for better compatibility with jQuery environments.
- Fixed handling of multilingual posts for header and footer components

4.3.1 26-10-27
- Added Full Focus Mode option to Single Template component
- Drag placeholder implementation for editable areas in the single template component
- Hooks settings implementation on common settings

4.3.0 26-10-26
- Added migration to move post Builder content into editable areas and update single-template slots
- Migrated button destination values and removed the component class from components-wrapper elements
- gjs-wrapper -> handle_post_content() moved to a backup file
- Reordered structure components in the builder components list to improve logical grouping and usability
--------------------------------------------------------------------------------------------------------------------------
!IMPORTANT: Use the migrator to update old theme components and settings to the latest structure
- filter_default_single_content removed from Single_Template.php
- Replace Section>Container with Single_Template>Editable_Area(slotId:main-slot) on CPT's that use "autocomplete" scripts
--------------------------------------------------------------------------------------------------------------------------
- App.js updated: Hide the custom css editor when the selected component has `stylable: false`
- Templates_Generator preserves `attributes` and maps custom `props` to the GrapesJS component root (e.g. `slotId`)
- Fixed migration to move page content into single-template > editable areas

4.2.7 26-10-22
- v23-Togglebox library update: Replace `data-boxid` with the UUID-based `data-item-uuid` and `data-uuid` relationship
- Fix issue with builder settings not being correctly applied
- Updated Header_Preview and Footer_Preview components to only display in the admin area

4.2.6 26-10-21
- Fixed component settings "leaking" between components of the same type on save, caused by reusing a shared
  group datastore across iterations instead of assigning a fresh one per component
  * (libs\ultimate-builder\classes\Field.php::save() -> $group->set_datastore( new Group_Datastore( $component_data ) );)
--------------------------------------------------------------------------------------------------------------------------
!IMPORTANT: This fix the bug created when cleaning up the component datastore on version 4.2.1
--------------------------------------------------------------------------------------------------------------------------

4.2.5 26-10-19
- Listing refactored to use an offcanvas element to show the content of the post when selected

4.2.4 26-10-16
- Updated Handlebars parsing features to improve date formatting with text literals
- Fix Related Posts custom query parameters handling
- Added download_file_type option to the Button component to specify whether the download should be a file or a URL
- Improved Post Content component to display in the builder the content from the classic WordPress editor

4.2.3 26-10-15
- Updated libraries script (html-to-image, grapesjs, leaflet) register to be loaded from the theme assets instead of CDN 
- Fixed clickable area handling for icon-and-text, spacer, and image components in the template engine actions
- Fix Carousel styles on dark mode
- Preset icon styles handling improved for icon-box component
- Added .apply-theme-colors class to the global settings panel container, component-settings and overlay wrapper for consistent theming
- Fixed issue with styles not being applied correctly in post modal

4.2.2 26-10-14
- Ultimate_Fields\Actions_Control field implementation
- Cleaning of the data that components store in their datastore
- highlight selected parent when component is dragged
- Added subtle styling to export and import builder buttons

4.2.1 26-10-13
- Cleaned up component datastore on save and before exporting in the ultimate builder field
  keys cleaned up include 'settings', 'scroll_animations_settings', 'actions_settings', 'visibility_settings', and '__hidden'

4.2.0 26-10-12
- Listing filters refactored to use GJS components instead of repeater groups
- Hooks and filters removed: 
  * filter_filters_repeater
  * display_custom_filters_repeater_group
--------------------------------------------------------------------------------------------------------------------------
!IMPORTANT: Use the migrator to update old Listing component query parameters and taxonomy handling to the new structure
--------------------------------------------------------------------------------------------------------------------------

4.1.0 26-10-09
- Query Parameters tab and repeater added to Listing component
- Migration files reordered on the basis of their version numbers
- Tax_Query repeater added to Listing component
--------------------------------------------------------------------------------------------------------------------------
!IMPORTANT: Use the migrator to update old Listing component query parameters and taxonomy handling to the new structure
--------------------------------------------------------------------------------------------------------------------------

4.0.1 26-10-07
- Builder settings panel implementation
|-- Added support for customizing component behavior based on builder settings
|-- default section padding and columns-gap settings added to the builder settings panel

4.0.0 26-10-02
- Page content metadata refactorized to use the new Page_Content component structure
|-- page content component now holds all the content generated on the builder, replacing the old container component
|-- External scripts that autocomplete page data hooked to wp_insert_post must now use the new page-content component
    instead of the old container component and use container components inside sections.
|-- container component refactored to work as a regular component and now lives inside sections
|-- layout handling removed from common settings and components
|-- Removed support for .full-width class
|-- .global-wrapper removed from header.php and footer.php
|-- .footer-content wrapper removed from Footer component
|-- Import/Export functionality added on ultimate builder field for version 4.0.0 and above
--------------------------------------------------------------------------------------------------------------------------
!IMPORTANT: Use the migrator to update old page_content metadata to the new Page_Content component structure.
--------------------------------------------------------------------------------------------------------------------------

3.16.3 26-09-30
- Reordered marquee and lightbox initialization sequence to ensure proper loading and functionality
- Added create_slider_uid_on_the_fly method to Gallery component to automatically generate a unique slider UID if not set
- Set DEFAULT_CAROUSEL_THEME constant to define the default theme for carousels
- Updated gjs-carousel component to use DEFAULT_CAROUSEL_THEME as the default theme if no specific theme is set
- Improved handling of slider settings propagation from listing components to inner carousel components within the builder
- Import/Export functionality added on ultimate builder field

3.16.2 26-09-29
- gjs-row-and-cols plugin updated: Improved handling of initial column styles across all breakpoints, 
  ensuring consistent layout on different devices.
- gjs-togglebox plugin: Added handleTemplateChange method to togglebox view to update template-specific classes  without re-rendering the entire component
- v23 togglebox library: Fix _maybe_scroll_to_target() to ensure proper scrolling behavior
- imagesloaded script added as a dependency for main scripts to ensure proper loading order
- Added context menu options for archive-posts component to include listing actions

3.16.1 26-09-28
- Maybe reflow map size when template changes (for Google Maps and Leaflet) in the v23 togglebox library
- map__gmap renamed to map-component__map
- Pseudo-element for active tab button indicator on tab style 2 and tab style 1

3.16.0 26-09-26
- Standardized component type classes by adding the `type` as a class inside `classes` when missing
--------------------------------------------------------------------------------------------------------------------------
!IMPORTANT: Use the migrator to update old components to the new standardized class structure
--------------------------------------------------------------------------------------------------------------------------

3.15.23 26-09-24
- Updated Reusable Section component to properly wrap content with component wrapper for consistent styling
- Removed default flex-wrap:wrap from components-wrapper component, this setting must now be applied explicitly if needed

3.15.22 26-09-22
- Excluded meta_queries_tab and meta_queries fields from the Archive Posts component listing fields
- Added &:has(img) selector to icon-box component to handle image corner cases

3.15.21 26-09-21
- Gallery component updated to include responsive gutter-fix for margins and widths defined in the SASS file
- Added overflow: hidden to icon-box component to handle image corner cases
- Gallery component improvements for responsive gutter handling and placeholder images

3.15.20 26-09-19
- Meta queries support added to Listing component
- Added posts_count shortcode to display the number of published posts for a given post type
- Added page-id-[ID] class to canvas body for better styling of individual pages
- gjs-video plugin updated to sset `droppable` to `false` for video components
- Featured Media Component updated to exclude caption fields and use {{post.thumbnail}} as the default image source
- Added alignment option to Social Share component for better control over buttons positioning
- Fixed issue with eventTrigger parameter not being set correctly in post actions

3.15.19 26-09-18
- Added create_slider_uid_on_the_fly method to Carousel component to automatically generate a unique slider UID if not set
- Added width to featured-media component to handle aspect ratio for media elements
- Featured Media Component moved to template_parts blocks category and included on single_template cpt
- Featured Media Component review and updates: added support for video_settings
- Added date_format filter to Handlebars for formatting ISO date strings in templates

3.15.18 26-09-17
- Updated gjs-plugins to set its library names to its respective plugin names
- Added single-[cpt] class to canvas body for better styling of single custom post type pages
- Added .content-wrapper class to #content and wrapper gjs-component for consistent styling
- Added eventTrigger parameter to do_post_action function to track the DOM element that triggered the action
- Added date_parts array to the post context, providing separate year, month, and day values for better date handling in templates

3.15.17 26-09-15
- Added hide_empty option to taxonomy filters in the listing filter component
- Fixed issue with flip box component ID handling for silent updates
- Tab-style-8 implementation

3.15.16 26-09-09
- Fixes issue on ajax loading of posts related to empty taxonomy terms
- resizable property removed from header-logo component because it was not taking effect for the sticky version
- Spacer component now has a default height of 30px set via its style property
- Isolated ungrouped lightbox triggers
- Fixed postcard CPT template styles being injected as an extra carousel/masonry item on ajax listing reload
- height: calc(100% + 60px) comment in _sideNav.scss
- Carousel component now has a unique slider UID generated on the fly if it is not explicitly set in the slider settings.
- App.js updated: Improved transition and transform sectors for better handling

3.15.15 26-09-08
- Added pulse component styles in style.scss

3.15.14
- Added language attributes to the HTML tag for better accessibility and SEO.

3.15.13 26-09-01
* .icon--left class removed from gjs-icon-and-text component because it is a computed class based on the icon_position datastore value
* import components-wrapper component styles on style.scss
* Updated buttons component styles in style.scss

3.15.12 26-09-01
- Theme_Version class implementation: tracks the installed theme version in the database (mv23_theme_version option) 
  against the current style.css version, replacing manual style.css version checks
- Migrator now skips migrations already applied based on the installed version, instead of running all of them on every page load
- Dashboard widget implementation: notifies admins when there are pending migrations, with a direct link to the Theme Migrator page

3.15.11 26-08-28
- Moved ultimate-builder JS files from libs/ultimate-builder/assets/ to src/js/builder to be compiled into a single bundle

3.15.10 26-08-27
- Builder app.js updated: Added keyboard shortcuts for toggling left sidebar panels 
  (Layers, History, Global Settings, Pages) using `ctrl`/`command` + respective keys.
- Added equalize post cards height option to listing component to allow users to match the height of all post cards within a listing

3.15.9 26-08-26
- Added Language visibility rule for Polylang/WPML integration

3.15.8 26-08-21
- gjs video/image plugins updated
- Add droppable property to gjs-icon-and-text component to prevent dropping other components inside it, 
  as it is meant to be a self-contained component with a specific structure and layout
- Review Button fields ui
- gjs-row-and-cols plugins updated to fix i18n on context menu options
- components-wrapper has flex-wrap: wrap by default to allow wrapping of components inside it when the available space is not enough, 
  improving the layout and responsiveness of the components inside the wrapper
- Set controls_position to center by default on slider settings to ensure that the navigation controls are centered on the slider by default, 
  providing a consistent and visually appealing layout for the slider component

3.15.7 26-08-20
- Fix: Ensure sidenav save its opening trigger when opened programmatically, 
  to allow proper focus management and accessibility support when the sidenav is opened without a user interaction

3.15.6 26-08-08
- Accessibility Improvements on listing with expander: added aria-expanded and aria-controls attributes to the expander button for better accessibility 
  and screen reader support, and added focus management to ensure that focus is properly handled when the expander is opened and closed
  
3.15.5 26-08-05
- Accessibility Improvements on listing expander: added aria-expanded and aria-controls attributes to the expander button for better accessibility 
  and screen reader support, and added focus management to ensure that focus is properly handled when the expander is opened and closed

3.15.4 26-07-30
- Accessibility Improvements on Theme Navbars, Megamenus and Offcanvas Elements
- skip-link button implementation to allow users to skip to the main content of the page for better accessibility and navigation
- Fix Carousel to read columns and columns_gap from the correct args when used inside related-posts components
- Accessibility Improvements on Modals: added aria-modal, aria-hidden and role attributes to modals for better accessibility and screen reader support, 
  and added focus management to ensure that focus is properly handled when modals are opened and closed

3.15.3 26-07-24
- V23_ToggleBox library updated to 10.2.0 with accessibility improvements

3.15.2 26-07-23
- Added autoplay button output setting to slider settings to allow users to choose whether to show or hide the autoplay button on the slider, 
  with a default value of true to show the button by default
- Fix slider_uid property name on Slider_Settings::get_default_groups() method
- v23-togglebox files synced to v23-togglebox repo to ensure compatibility with the latest version of the togglebox plugin
- Listing Filter Component Improvements:
|-- filter_filters_repeater filter implementation to allow modifying the filters repeater structure and add custom filter group types,
    giving more flexibility and customization options for the listing filter component
|-- display_custom_filters_repeater_group action implementation to allow rendering custom filter group types on the frontend, 
    giving users the ability to create and display their own custom filter groups in the listing filter component

3.15.1 26-07-22
- Clear unused scripts: content-slider.js, components-wrapper.js
- Update context-menu.js: Add `link` action type to support clickable links in the context menu, with customizable `href` and `target`
- Add edit postcard template action to listing component context menu to allow users to quickly edit the postcard template used in the listing

3.15.0 26-07-18
- Slider Settings Implementation: new settings to allow users to customize the behavior and appearance of sliders on
  carousel, listing and gallery components, including options for autoplay, navigation, pagination, and more
- All the code related to wp-media-folder has been moved to WP_Media_Folder_Support Class, to improve code organization and maintainability
- Shortcode theme_gallery has been removed, use the new gallery component instead
--------------------------------------------------------------------------------------------------------------------------
!IMPORTANT: Use the migrator to update old components to use the new slider settings structure
--------------------------------------------------------------------------------------------------------------------------

3.14.10 26-07-17
- Uf Improvement: Enable prefix for checkbox fields

3.14.9 26-07-15
- Flip Box Improvements:
|-- flipbox-front and flipbox-back components no longer keep their own datastore: they share the datastore of the closest ancestor 'flipbox' component, 
    so only one datastore gets saved per flipbox (see gjs-extend-components.js resolveDatastoreOwner)
|-- flipbox no longer delegates select commands to the front component, allowing users to select the whole flipbox to add custom CSS and styles
- .highlight-inner-message utility class implementation to allow showing a message inside empty components on the builder canvas, 
  to provide guidance to users on how to use the component and what content is expected

3.14.8 26-07-14
- filter_single_template_query_args filter implementation to allow modifying the query arguments used to fetch single_template posts, 
  allowing users to customize the query and retrieve specific single_template posts based on their needs

3.14.7 26-07-11
- Common settings control fix: Remove rule_operator if rules is empty

3.14.6 26-07-10
- Lightbox Improvements:
|-- mv23RefreshLightbox() method implementation to allow refreshing the lightbox when the listing is updated
- Fix Ajax_Load_Posts to use the correct postcard template when the listing is updated
- Template_Engine::is_restricted() method implemented on accordion button component

3.14.5 26-07-09
- Listing Filter Improvements:
|-- custom field group support on listing filter component to allow users to filter posts based on custom fields
|-- if there is not a listing connected, the filter works as a search form, 
    allowing users to be redirected to the archive page with the filter settings applied
|-- customize_main_query() method implementation to allow customizing the main query on archive pages based on the filter settings applied, 
    allowing users to filter posts based on custom fields and other criteria
|-- Listing_Data_Provider class implementation to provide data to the listing component based on custom params or the main query
|-- send query_args to ajax_load_posts() instead of re-building the query_args from the listing settings
|-- reset button implementation on listing filter component to allow users to reset the filter settings and return to the default state
|-- Listing_Filter::get_view_template() method implementation to provide the view template preview on the builder canvas
- Related Posts Improvements: 
|-- Exclude certain taxonomies (e.g. 'post_translations') from being used as query params for related posts, 
    to prevent issues with the Polylang plugin which creates these taxonomies and can cause unexpected behavior when fetching related posts
|-- Add listing settings to the related posts arguments to allow users to customize the listing layout and behavior for related posts
- add icon-box class to togglebox state icon
- getSEOValue() method implementation on field-ultimate-builder.js to allow getting the SEO value of all text-editor components

3.14.4 26-07-08
- App.js update: 
|-- **Custom CSS Editor bugfix**: Live preview no longer destroys Style Manager styles
|-- Disabled `autoComplete` on `<TextInputField>` to prevent browser autofill from interfering with CSS property editing in the Style Manager

3.14.3 26-07-07
- Code Component: use Handlebars::parse() to parse the content before rendering it, allowing users to use Handlebars expressions 
  and dynamic data in the code component
- Document::add_document_data_to_handlebars_context() method implementation to add document data to the Handlebars context, 
  allowing users to access document information such as file url, file size, and other metadata in their templates and components
- Additional classes setting implementation on actions settings to allow users to add custom classes to the generated link 
  for better styling and customization
- Handlebars::parse() method implementation on reading additional classes settings to allow users to use Handlebars expressions 
  and dynamic data in the additional classes settings

3.14.2 26-07-06
- use set_fields_callback instead of add_fields on Extend_Nav_Menu_Widget to avoid issues with Menu component being loaded too early
- remove pointer-events: none from marquee imgs to allow images to be inteactive and clickable

3.14.1 26-07-04
- data-theme 1 styles implementation on tns sliders to allow users to use the default theme styles on the carousel component

3.14.0 26-07-03
- Listing Filter Component Implementation
- before/after_posts_filter action hook removed from listing component
- [posts_filter] shortcode removed
--------------------------------------------------------------------------------------------------------------------------
!IMPORTANT: Use the migrator to extract the filter from the listing components
--------------------------------------------------------------------------------------------------------------------------

3.13.2 26-07-03
- Standarize icons on carrousel, togglebox and accordion components to use the same icon set for consistency across the builder

3.13.1 26-06-24
- Listing::hide_permalink() method implementation to allow hiding the permalink on postcard items
- Core\Offcanvas_Elements\Duplicate moved to Core\Builder\Duplicate; now accepts an array of post types 
  so postcard duplication also regenerates builder IDs
- Fix gjs-listing to extract and paste postcard <style> if it exists when rendering a listing component
- Update listing comp on builder when posts are selected in manual mode
- Set public to false on all built-in post types

3.13.0 26-06-23
- Postcard CPT Implementation: new post type to allow users to create postcards with custom content and styles
|-- support for dynamic data from the current post
|-- filter_post_card_permalink filter removed from Post_Card::get_permalink(), 
|   use post_link and post_type_link filters instead to modify the permalink when needed
|-- custom components:
|---- Postcard_Trigger: new required component to trigger the action configured on the parent listing
|---- Featured_Media: new optional component to display featured image or video on the postcard
- Context_Condition visibility rule implementation to allow users to show/hide components based on the current context of the post, 
  such as the current post type, post meta, or other contextual information handled by the Handlebars context
  
3.12.23 26-06-20
- Hide carousel controls on builder when the carousel type is set to marquee
- Commented out the automatic carousel items wrapping to avoid issues with carousel items reordering from layers panel
- Deleted the automatic carousel item wrapper code
- Refactor marquee.js to use a Constructor Pattern and implement drag events to allow users to manually drag the marquee content
- Update gjs-image plugin: Fix context menu action for background color to work with partial updates and rerender the context menu
- Implemented conditional comparison operators in Handlebars

3.12.22 26-06-15
- Fix: Avoid accordion button title html if the title is empty to prevent rendering empty tags
- Tab button behavior implementation on Accordion component to allow users to choose between default behavior (only open the item) 
  or toggle behavior (open/close the item) when clicking on an already active tab, giving more control over the interaction of the accordion component

3.12.21 26-06-11
- Start index setting implementation on Accordion component to allow users to choose which item will be open by default when the accordion is rendered
- Comnponents spacing added to .togglebox__btn

3.12.20 26-06-09
- Carousel theme implementation on gallery component

3.12.19 26-06-06
- Small tweaks on styles to force a space to drag components into wrappers components:
  * [data-gjs-type="container"] now have 5px padding top and bottom
  * [data-gjs-type="column"] now have 10px padding top and bottom
  * [data-gjs-type="components-wrapper"] styles are removed because they were causing "misalignments"
- App fix: Implement isFinal flag in GCMColorPickerBridge to distinguish between live preview changes and final confirmed changes, 
  allowing for better undo stack management

3.12.18 26-06-05
- Carousel Component Fix: pause the slider before navigating to the next/previous slide and resume autoplay after the navigation, 
  to prevent issues with autoplay getting stuck or behaving unexpectedly after manual navigation
- .gallery-slider-animation-in and .gallery-slider-animation-out classes implementation on tns sliders
- filter_listing_query_args implementation on posts filter to allow filtering the ajax_load_posts query arguments
- UF improvment: .small-object-preview class for small previews in wp_object field

3.12.17 26-06-04
- Fix Breadcrumbs Component: if the last item in the breadcrumbs has a URL, it should be rendered as a link
- Actions filters implementation:
  - filter_builder_action_options: to allow modifying the available options for actions settings
  - filter_builder_custom_action: to allow handling custom actions or overriding built-in ones, with access to the full component args for context
- Fix gjs-wrapper: post content migration no longer triggers the "unsaved changes" browser alert after saving
  - Root cause: GrapesJS's handleUpdates() uses setTimeout(0) internally to increment changesCount, so
    clearDirtyCount() called synchronously was always overwritten by queued timers; gjs-datastore-undo.js
    also increments changesCount directly in pushToStack(), bypassing UndoManager.stop()
  - Solution: attach a reactive listener on editor.em 'change:changesCount' that immediately calls
    clearDirtyCount() whenever the counter rises above 0, keeping it pinned to 0 for the entire
    duration of the migration + save; listener is removed and window.onbeforeunload is explicitly
    nulled after a 500 ms settling window once all async callbacks have fired
- gjs row plugin update: Access to contextMenu with a safe check to prevent errors if the plugin is not available
- Implements theme_init_components_[before/after]_category hooks to allow registering components before or after a category is registered, 
  giving more control over the order of components in the builder

3.12.16 26-06-03
- UF FIX: openVariantsPopup called removeScreen() manually in the save handler, 
  but the overlay system already wraps button callbacks to call removeScreen() automatically when save() returns true. 
  This double call popped undefined from the empty views array, throwing a TypeError that blocked the variant value 
  from being saved and the preview from re-rendering.
  Solution: remove the explicit overlayLayer.removeScreen() call, relying solely on the automatic mechanism.
- Add excerpt to the Handlebars context in the builder to allow using {{post.excerpt}} in templates and components
- Frontend::get_effective_wrapper() method implementation to determine the correct wrapper on single templates
- Add date to the Handlebars context in the builder to allow using {{post.date}} in templates and components
- Social Share Component: add styles setting to allow users to choose between different predefined styles for the social share buttons, 
  and a more_icon setting to choose the icon for the "more" button when there are more networks than the ones shown by default
- Handlebars improvment: add a filter to wrap text in spans with a custom class
- Breadcrumbs Component Implementation: new component to display breadcrumbs with dynamic data from the current page, 
  with customizable separator and option to show/hide the home link

3.12.15 26-05-30
- License updated to GPL-2.0-or-later (split license model)
  - PHP files: GPL-2.0-or-later
  - Ultimate Builder JS bundle (builder.js): Proprietary — All Rights Reserved

3.12.14 26-05-30
- GLightbox fixes and improvements
  - Fix CSS selector specificity: :has(iframe) was being stripped by the CSS minifier, breaking iframe-only overrides
  - Replace :has() approach with a JS-driven class (mv23-iframe-slide) toggled on open/slide_changed events
  - Fix iframe centering: use position:absolute + translate(-50%,-50%) instead of flex alignment
  - Fix external image URLs without recognized extension (e.g. CDN URLs) rendering with broken layout at desktop widths
    by explicitly emitting data-type="image" / data-type="video" in gallery.php
  - Fix blank description panel appearing for items without caption: only emit data-description attribute when caption is non-empty

3.12.13 26-05-30
- Replace FancyBox with GLightbox (MIT license)
  - Removed fancybox.umd.js and fancybox.css
  - Added glightbox.min.js and glightbox.css
  - Rewritten fancybox.js module to initialize GLightbox
  - Updated galleries.js to open grouped galleries programmatically with GLightbox
  - Updated subscribe-to-continue.js to use GLightbox for preview/download file popups
  - Updated data attributes across PHP files: data-fancybox → data-gallery / data-glightbox, data-caption → data-description
  - PDFs open standalone as iframe via data-glightbox attribute (auto-detected by extension)
  - GLightbox iframe overrides added to glightbox-overrides.sass

3.12.12 26-05-30
- Minor bug fixes and performance improvements
  - add silent option when updating datastore on global styles to prevent populating the undo manager
  - fix radio colors on dark mode
- UF Font.js improvements
  - Add an "Edit Variants" button to the font field interface that opens the Google Fonts page for the selected font family,
   allowing users to easily view and select different variants of the font directly from the builder interface.
- Core\Admin\Classic_Editor class implementation to ensure the classic editor is used in the builder context 
  and prevent conflicts with Gutenberg styles and scripts

3.12.11 26-05-29
- Improve link post format implementation to allow users to choose between external URL, internal page or file as the link destination

3.12.10 26-05-26
- if it's an icon and text component and the clickable area is set to inner content
  force entire component to be clickable, because of the structure of the component
- oce-modal-close implementation on offcanvas elements to allow editing its styles from the style manager
- if the offcanvas element is dismissible, show the close button, if not hide it

3.12.9 26-05-25
- HashEvent and UrlParam implementation for offcanvas elements to allow triggering offcanvas elements based on URL hash and URL parameters, 
  and automatically clean the hash from the URL when the offcanvas element is closed
- fix a possible polylang-issue in Archive_Posts.php where tax_params is populated with a post--language taxonomy that doesn't exist, 
  causing the listing to break, remove post--language taxonomy from tax_params if it exists, to prevent issues with polylang

3.12.8 26-05-23
- clickable_area implementation on actions settings

3.12.7 26-05-22
- Canvas Improvements:
  - Add links to edit footer and header templates
- Fix border sector to show the correct current value instead of default
- Duplicate_Page class implementation to allow duplicating pages from the admin pages list, 
  with support for duplicating all page meta including builder content and settings, 
  and redirecting to the new page edit screen after duplication
- Offcanvas Elements Improvements: Add a duplicate method to handle the duplication of offcanvas element posts

3.12.6 26-05-21
- Uf Fix: renderAttachment() method on gallery for font files
- Review Theme Options > Fonts to correctly handle custom fonts
- Compile custom_css on Header and Footer components
- Fix extend-bg script to properly handle the case where the component extends its background to both sides
- Use --blog-color on body#tinymce.wp-editor
- Fix UF button, input and select elements height in wp version 7
- **Spacing Spots**: Add css on demand with a component property. 
  E.g. cssSpots:['padding', 'margin'] will only add the spacing spots for padding and margin, instead of all spots

3.12.5 26-05-20
- **Custom CSS Editor**: Per-component CSS textarea in the Style Manager with `%root%` placeholder support
  - `%root%` is automatically resolved to the component's unique selector on export
  - CSS is stored per-device (`custom_css` map on the component model, keyed by device ID)
  - Live canvas preview via `editor.Css.addRules()` with `shallow: true` (rules excluded from standard export)
- Placeholder support for textarea field on Ultimate Fields
- custom_global_css option implementation on global styles to allow users to add custom CSS that will be applied globally on the site, 
  with a textarea field in the global styles settings for easy management
- Fix: ensure global styles and theme options datastore changes are properly handled when previewing the page on the builder, 
  to keep the preview in sync with the latest changes made by the user
- CodeMirror support for textarea field on Ultimate Fields, allowing users to have a better code editing experience 
  with syntax highlighting and other CodeMirror features when editing textarea fields with CodeMirror enabled
- **ViewControlsDropdown**: Added support for external configuration via `viewControlsOptions` prop
- Added "Edit Theme Options" and "Edit Global Styles" buttons to the view controls dropdown in the builder header for quick access to these settings pages

3.12.4 26-05-19
- Use user google api key for fonts selector if defined on theme options, otherwise fallback to constant if defined
- Button component: add new outline button styles and move style selection to a separate tab
- Update translation files
- Review single header preview
- Fix offset option on listing component

3.12.3 26-05-18
- Fix current-menu-item selector on context menu options to properly apply active styles on menu items when they are selected
- Heading style 11 implementation
- Insert style tag on post modal content to prevent losing single template styles on postcard preview

3.12.2 26-05-16
- Masonry layouts refactor to use Packery library instead of Masonry, to improve layout stability
- Bug: Force droppable false on gjs-gallery component
- Remove grid-stack-gallery margins support (not working in columns layout)

3.12.1 26-05-15
- Remove gallery margins
- filter_post_meta_box_post_types to reuse post format and featured video meta box on custom post types

3.12.0 26-05-14
- Migrates the monolithic "typography_css_vars" option into four separate options:
|-- typography_settings  → base typography CSS vars
|-- headings_settings    → heading CSS vars
|-- links_settings       → link decoration CSS vars
- Renames the legacy "containers_width" option to "containers_settings".
- Implements a device switch on global styles to allow styling for different devices and preview the changes on the canvas, 
  improving the responsive design capabilities of the builder and allowing users to create more tailored styles for different screen sizes.
--------------------------------------------------------------------------------------------------------------------------
!IMPORTANT: Use the migrator to update old typography_css_vars and containers_width options to the new settings structure
--------------------------------------------------------------------------------------------------------------------------

3.11.4 26-05-13
- Remove stylable: false from header logo component to allow styling it from the style manager

3.11.3 26-05-12
- oce_uid implemented as the main identifier for offcanvas elements instead of the id attribute, 
  to prevent conflicts with other elements and ensure a unique identifier for each offcanvas element, 
  especially when multiple elements are present on the same page
- Head and Footer scripts implementation

3.11.2 26-05-11
- Fix multi language support for footer preview

3.11.1 26-05-09
- Implemented an action setting to interact with a tns slider
- Removed support for logos on theme options
- **SelectorManager states**: Removed `:nth-child()` and added `:focus`
- Set savable on wrapper component to allow saving its content (inside the main container) as template and reusing it on other pages

3.11.0 26-05-08
- Conditional Rendering Implementation: 
- new class to handle the conditional rendering of components based on different rules and conditions defined by the user, 
  allowing to create dynamic and personalized content that adapts to different contexts and user interactions
- Template_Engine::is_private() method renamed to is_restricted()
- rule_operator added to visibility settings to allow users to choose between "all" or "any" rules to hide the element
  -------------------------------------------------------------------------------------------------------------
  !IMPORTANT: Use the migrator to update old visibility settings to the new conditional rendering rules system
  -------------------------------------------------------------------------------------------------------------
- Counter Component Improvement: add an option to format the value with thousands separator
- set noUndo option when changing the __wrapperReference on carousel items to prevent unnecessary undo steps

3.10.1 26-05-07
- set noUndo option when changing the __temp_sticky_header_editing property
- Improvement: add a dynamic script to modify .full-width elements to account for scrollbar width 

3.10.0 26-05-06
- Migrates scroll_animations_settings in the datastore to the new field schema defined in the Scroll Animations container
  -------------------------------------------------------------------------------------------------------------
  !IMPORTANT: Use the migrator to update old scroll animations settings to the new schema
  -------------------------------------------------------------------------------------------------------------

3.9.13 26-05-06
- Fix: Header Preview not showing on canvas due to double fixed positioning
- Fix: Prevent Carousel::setCurrentSlideIndex() method from being added to the undo manager stack
- Implement Carousel::showCurrentSlideIndex()

3.9.12 26-05-05
- Color picker from `gjs-context-menu` now reuses the React `ColorPickerPopover` component
- Make gradient UI handlers focusable for keyboard navigation
- Fix save-template-system to include custom properties that dont start with __temp on the extracted template data, 
  to prevent losing important data that is not part of the component model but is still needed for the template to work properly 
  (e.g. devicesControl property on togglebox component)
- Implements savable property on gjs components model:
  - Apply savable false on column component to prevent saving the columns as templates, 
    as they are meant to be used as inner components and not as standalone templates
  - Read savable property from component model to conditionally render "Save as Template" button in context menu header
  - Implement savable property for image component to allow saving the component as template
- Fix carousel autoplay settings  

3.9.11 26-05-04
- Full redesign of the color picker popover

3.9.10 26-05-02
- Handlebars.js improvements:
  - Add support for filters, fallback values and more complex expressions inside conditionals
  - replace __handlebars() method with Handlebars.parse

3.9.9 26-05-02
- Refactor gjs-togglebox:
  - Implements custom_datastore_change_callback to handle datastore changes in a more flexible way
  - scroll_target and animation properties are now included in the devicesControl object,
  allowing for better control over the togglebox behavior across different devices and states
- Fix handle common settings to remove container when layout setting is not used 
- Implement gsap scrolltrigger plugin on theme navbar module to handle active state of menu items when scrolling through sections with scrollspy class

3.9.8 26-05-01
- Fix .cmp-action active effect on flipbox component

3.9.7 26-04-30
- disable_header_height_calculation_on_anchors option implementation: add option on global settings to disable header height calculation on anchors,
  and use it on the frontend to prevent adding extra space when navigating to anchor links if the header is fixed and transparent

3.9.6 26-04-29
- Fix trigger_carousel method on scroll animations script

3.9.5 26-04-24
- Icon List Component Implementation
- When a datastore value changes for a component inside an icon list with multiple edit mode active, 
  apply the same change to all inner components of the same type so they stay in sync.

3.9.4 26-04-23
- Fix broken image on Image Component
- UF Improvement: Add file name to gallery item preview
- Redirect single/archive template page to connected post type / taxonomy single page instead of showing the single template content, 
  to prevent confusion for users and ensure they are redirected to the correct page when trying to preview or access a single template directly
- Refactor togglebox button to handle datastore changes on a custom callback

3.9.3 26-04-22
- Send archive_settings to have context about page for posts and shop page on the builder when editing an archive template
- Fix z-index of secondary menu on adaptive navbar and sub-menu on global menu styles
- imagesLoaded library implementation on masonry layouts to prevent layout issues and ensure proper initialization of masonry when images are still loading
- handle_editor_resize() implementation on listing and archive page structure components to trigger a global resize event when the editor device is changed, 
  allowing components to adjust their layout accordingly and prevent layout issues on responsive designs
- Add outlines to section component to improve visibility on the editor canvas
- Fix expander position on listings
- Context Menu fix: style:custom event listener commented out to prevent excessive updates on context menu during style changes. 
  Context menu is now updated on open, ensuring it reflects the current state without causing performance issues.
- gjs-row-and-cols: update-space-between-components works with row-gap property instead of column-gap

3.9.2 26-04-21
- Fix Carousel component to not show nav controls when there is only one slide
- Fix Bug on Listing::builder:before-save-editor to delete just carousel items inside listing components instead of all carousel items on the page
- Load masonry gallery script only when images are fully loaded to prevent layout issues
- Check for conditional posttype rules to determine if component block should be rendered on the builder
  (e.g. only show a block if is a page and is page_for_posts, etc.)
- Fix Listing Component: destroy and re-initialize masonry instance when listing is updated with masonry template to prevent layout issues
- Internationalization: Add missing translation keys for adaptive navbar label
- Fix bug on Gallery shortcode: missing .marquee-track opening tag

3.9.1 26-04-20
- Fix masonry-galley column width on large devices
- Masonry template implementation on Listing Component

3.9.0 26-04-17
- Carousel Parts Implementation
  -------------------------------------------------------------------------------------------------------------
  !IMPORTANT: Use the migrator to update old carousel components to use the new carousel parts structure
  -------------------------------------------------------------------------------------------------------------
- Carousel implementation inside Listing Component to allow using carousel as a listing layout
- Handle custom_datastore_change_callback on Archive Posts component to re-render the listing when certain settings change
- Fix postcard_settings not being sent to postcard template on listing component
- Fix Handlebars:get_context() to include taxonomies terms in the context for single templates, allowing to use them in the templates and components
- Fix handleCommonSettings(): dont remove full-width if component has full width layout
- Fix gjs-togglebox: Replace addClass() and removeClass() with classList.add() and classList.remove() methods to avoid populating models classes array,
  as these interactions are purely visual and not meant to be stored as part of the model state.

3.8.4 26-04-16
- Fix Carousel component: remove calls to event.stopPropagation() from navigation methods 
  so selecting components inside the carousel no longer disrupts the editor canvas
- Implements datastoreDefaults property on gjsExtendComponents to allow defining default datastore values for components, 
  which will be used when creating a new component
- next-post and previous-post actions implementation on Actions.p to allow navigating to the next and previous posts
- Fix .full-width class to set max-width to 100vw to override images max-width
- Fix helper classes handling on handleCommonSettings() to properly add and remove helper classes based on the current settings
- Implements editor.handleCommonSettings() on gjs-image custom datastore change callback
- Fix for placeholder image when full-width class is applied
- Remove unused libs: ultimate-fields-layout-control and columns-layout
- Add text-transform property to style manager configuration
- Implement Template_Engine::check_actions() on Icon and Text component
- Fix postcards to use the style defined in the arguments
- Fix Carousel component: Dont show nav if nav settings is not enabled
- Carousel component: add startIndex setting and implement it on createTnsSlider function

3.8.3 26-04-15
- Make components wrapper inside Icon and Text componente selectable to handle components spacing
- Add width 100% to theme-gallery to avoid layout issues
- Fix datastore change handling to update image src correctly when related fields change
- Clear actions common settings if no action is selected
- Fix handleCommonSettings() to append a container element if layout2 is selected and remove it if another layout is selected
- Fix Handlebars:get_context() for single_template post type editing
- Fix registerStyles() on gjs-template-placeholder to properly register media query styles
- Improvement: Async version of getPreparedFileObject: Checks the UltimateFields cache first; 
  if not found, fetches the attachment via wp.media and adds it to the cache for future sync access.
  Implemented on icon-box component
- Implement ensureComponentStructure() on icon-and-text component to maintain a consistent internal structure 
  and prevent issues with missing or misconfigured child components, especially when users modify the component structure 
  or when migrating from older versions

3.8.2 26-04-14
- ToggleBox Improvements:
- Read default state icon from BUILDER_GLOBALS.togglebox_state_icon to allow users to set a custom one
- Set default title for togglebox-button if not set to prevent empty buttons and improve usability
- Accordion style 3 implementation
- Auto select the new item when adding a new one
- Stop and start undo manager when selecting items to avoid creating undo steps
- Heading style 10 implementation
- Update gjs-heading to preview heading style 10
- Button component review to handle placeholder bars
- Fix layout 2 styles (.container) on builder canvas
- Fix getComponentStyle() to look for style from current device up to desktop
- Add fake-content on header editor screen to simulate the presence of content and make it easier to design the header
- Scroll-driven sticky header editing implementation
- If image is smaller than its container, set the image width to its original width, so it won't be stretched
- Fix component:clone event to consider the case when component use delegate attrribute (flipbox)

3.8.1 26-04-13
- Fix: Ensure the custom_datastore_change_callback is properly called on all flip box components to synchronize changes 
  with the main component, preventing issues where changes to the front or back of the flip box were not being reflected 
  in the main component's datastore and view
- Fix: delegate flipbox-front and back remove event to parent flipbox
- Fix: delegate flipbox-front and back copy event to parent flipbox
- Implement before_group_create filter on testimonial component
- Fix: Make flipbox pseudo-elements non-interactive to prevent issues with selecting content inside the component
- Comment .components-wrapper styles to prevent affecting other components and ensure they are only applied to the intended wrapper component
- State Icon implementation on Accordion Button Component

3.8.0 26-04-11
- Testimonial Component Implementation
  -------------------------------------------------------------------------------------------------------------
  !IMPORTANT: Use the migrator to update old testimonials components to use the new testimonial component
  -------------------------------------------------------------------------------------------------------------
- Implements remove_duplicate_classes() helper function in Template_Engine to clean up duplicate classes from the generated CSS rules, 
  ensuring that the final CSS is optimized and free of redundant class names that could cause specificity issues or unnecessary bloat
- Fix data-listing-args attribute on listing component to properly escape the JSON string and prevent issues with special characters 
  breaking the HTML output
- Fix: Create a fresh datastore when component is cloned to re-initialize the group model so all fields work properly on the cloned component
- Recursively copy children datastores from original to cloned component
- Clean up temporalCompStore when a component is removed to prevent memory leaks and ensure that removed components are properly 
  cleaned up from the editor's configuration

3.7.4 26-04-10
- Fix: Hide notices in the admin area

3.7.3 26-04-07
- Fix: Ensure the selectorsAdd property is properly included in the save template system when additional selectors are added, 
  allowing the template system to generate correct CSS rules for those selectors and apply styles as expected

3.7.2 26-04-04
- Carrusel Component Review

3.7.1 26-04-03
- Fix additional_attributes handling on Gallery Component to properly generate attributes array 
  for Template_Engine and avoid issues with attributes not being rendered or being rendered incorrectly
- Fix togglebox item id generation when no id attribute is set to ensure correct button/item relationship
- Validate datastore data before appending spans to togglebox button
- Consolidate background properties into a single Background sector
- Writing mode and text wrap properties added to style manager configuration for improved typography control

3.7.0 26-04-02
- Review Togglebox Component:
- Remove togglebox-wrapper component, now togglebox component is the main one and handle all the logic
- Remove v23- prefix from classes and components names
- Implement animation on togglebox items
- Add togglebox actions wrapper to handle remove, select and add buttons
  -------------------------------------------------------------------------------------------------------------
  !IMPORTANT: Use the migrator to update old togglebox components to use the new structure and class names
  -------------------------------------------------------------------------------------------------------------

3.6.0 26-04-01
- Use column-gap CSS property to manage spacing between columns instead of gap
  -------------------------------------------------------------------------------------------------------------
  !IMPORTANT: Use the migrator to update old row components to use the new column-gap property
  -------------------------------------------------------------------------------------------------------------
- Add columns width presets to Row Component and update shared templates accordingly
- Uf Feature: Implement "use_buttons" property for Image Select field

3.5.2 26-03-30
- Review flipbox front and back alignment options  

3.5.1 26-03-28  
- Force space to drag components into wrappers components
- Review Counter Component
- Fix Template_Engine to handle attributes with key pair values

3.5.0 26-03-27
- Icon Box Component Implementation
  -------------------------------------------------------------------------------------------------------------
  !IMPORTANT: Use the migrator to update old icon and text components to use the new icon box component
  -------------------------------------------------------------------------------------------------------------
- Compile styles directly from page_content post meta instead of using a page_content_styles meta
- Review components-wrapper context menu options
- Review canvas styles
- Fix handleSelectParent and handleSelectChild in ComponentToolbar
- DEFAULT_BUILDER_POSTTYPES constant implementation and usage on Builder Options
- Include state in compile_styles_to_css to allow styling for different states like hover, active, etc.
- Fix compile_styles_to_css to handle media query styles in cascade order and generate proper CSS rules for them
- Set the initial columns breakoint on tablet instead of mobileLandscape, 
  so small devices (tablet and phone) will have the columns stacked by default
- Implement :state selectors in the template generator and in the gjs-template-placeholder component 
- add stretch option to align items in columns
- Move all ultimate fields stuff to libs folder

3.4.4 26-03-25
- Implements a .flipbox-trigger class to trigger the flip animation from external elements
- review i18n keys in style manager and update to ensure all new properties and options are properly localized
- Fix gap command on context menu options to work with the new update-css-property
- Flipbox component review

3.4.3 26-03-24
- Add dark mode buttons on oce-element context menu options
- Vertical menu item enhancement: remove hover color on dark mode for better visibility
- Add filter, backdrop-filter and blur settings to style manager 
- Fixes on background-size options
- noticeOnUnload added to prevent accidental loss of changes when navigating away from the editor
- Remove unnecesary flex-wrap: wrap from column component
- styleBg plugin migrated to local implementation for better control and customization

3.4.2 26-03-20
- gjsDatastoreUndo Implementation
- Merge consecutive datastore changes on the same component to improve undo performance
- Update translation files

3.4.1 26-03-17
- Dynamic data selector Implementation
- Enable Ultimate Fields UI by default and add an option to disable it on theme options > global settings
- 'Quick Add Section' implementation on container component
- Review context menu options
- handle partial updates on 'update-css-property' command for better performance during dragging

3.4.0 26-03-15
- Archive Page Structure Revision: new archive structure implementation with new components and builder blocks, 
  allowing to create templates for archive pages and assign them to post types, taxonomies or specific terms
  -------------------------------------------------------------------------------------------------------------
  !IMPORTANT: Use the theme migrator to migrate old archive structure implementation to archive templates
  -------------------------------------------------------------------------------------------------------------
- Reorder components to represent builder categories
- Add "Edit with WordPress" link on builder interface
- Update translation files
- Fix woocommerce sidebar support
- Temporaryly remove the option to assign archive and single templates to product post type, it will be added again 
  in future releases with a more complete implementation to handle the particularities of woocommerce templates
- If there isnt any archive template configured and is in blog pages (home, tag, cat) use the settings in page for posts
- add visual loading state on async components

3.3.0 26-03-14
- Single Template Implementation: new post type "single_template" and related classes and builder components 
  to allow creating templates for single pages and assign them to post types, taxonomies or specific posts
  -----------------------------------------------------------------------------------------------------
  !IMPORTANT: Use the theme migrator to migrate old single structure implementation to single templates
  -----------------------------------------------------------------------------------------------------

3.2.10 26-03-13
- Handle post content migration from classic editor to builder on gjs-wrapper
- Fix action migration

3.2.9 26-03-12
- Standardize social networks styles
- Handle placeholders on text editor
- add .menu-comp class to nav menu widget
- Use wp_loaded hook to add meta boxes on Menu Item and OCE to make sure some post types are registered 
  before we try to use them in the fields (like the product post type).
- Fix vertical nav colors and toggle-submenu position on list_terms_recursive
- show woocommerce shop_sidebar if is_archive()
- Fix gjs-button: transform button_style ('btn btn--main-color',etc.) to array
- Fix Template_Engine/Actions
- Fix comments_area shortcode to use the new Comments_Area component
- Add comments_open and comments_closed visibility options to Menu Item component

3.2.8 26-03-11
- Fix button styles
- force a space to drag components into the container
- {{post.title}} placeholder implementation
- Fix actions migration to new structure
- migrator_2_10_x_to_3_0_0/skip_migration filter implementation to allow skipping the migration of page_modules and other meta
  for certain pages based on custom logic, preventing potential issues and giving more control over the migration process
- Update app.js with z-index property

3.2.7 26-03-09
- Template System Implementation
- Translation files update
- Insert the template structure into the editor in three phases
- fix broken columns due to menu width
- fix templates system modal colors
- fix social-network group id on global settings
- fix icon and text component: get content-wrapper and ensure it has the proper classes and properties

3.2.6 26-03-07
- Consolidate all global settings into a single Global_Settings class and field group to simplify management and usage
- Update translation files
- Fix menu and testimonials widths on builder

3.2.5 26-03-06
- GrdidStack.js implementation for Gallery Component
- Implements posttypes setting on group builder data to allow restricting the builder block to certain post types
- Fix default values on typography fields

3.2.4 26-03-05
- Hide footer implementation
- Fix stickyHeader script to prevent errors when the breakpoint parameter is a string
- Make async-component-abstract no-droppable
- Review Gallery Component

3.2.3 26-03-02
- Fix: Remove Yoast SEO scripts deregistration to prevent breaking the plugin's functionality in the builder context
- Validate parameters in stickyHeader.js init function to prevent errors when called with invalid arguments
- Implements TinyMCE lifecycle helpers on gjs-extend-components.js 
  to allow initializing and destroying TinyMCE instances properly when components are selected and deselected on the editor

3.2.2 26-02-21
- Implements do_action_ref_array() on uf.ultimate_builder.save_component to allow passing arguments by reference,
  used by Theme Options to set a flag on component data when the custom datastore is created and used, 
  so the options are not saved twice on the custom datastore and on the group one
- Fix listing columns and gap default values not being set on the component settings
- I18n: Added spanish translations

3.2.1 26-02-18
- Header CPT implementation
- Review --components-spacing
- Fix Header Preview __additionalDataCallback
- Counter Component Implementation
- Improve template engine actions code: 
  * Change from returning a string to returning an array with start and end keys to allow more complex structures
  * Remove cover-all class from action
- Implements marquee direction setting
- Fix: add .components-wrapper class to single and archive main
- Improve Icon and Text Component to allow actions to be added to the icon element and not on the whole component
- Edit device settings to set canvas mobile width to 375px
- Update language files
- Fix colors on WP media modal buttons
- Footer Preview Implementation
- Fix content alignment settings in components wrapper
- Fix body padding top when place_content_under_header is active on gjs-wrapper.js
- handleCommonSettings implementation on listing component and fix some settings application on listing and gjs-wrapper components

3.2.0 26-02-12
- page_content_datastore meta implementation
- Review Button template
- Reorder constants
- Fix Listing Component: add dependency group for connected_posttype
- Fix single page and read single page settings on Post Title, Related Posts and Social Share
- Remove last page_content_components reference
- UF Fix: Add "--Select an option--" as first option to give an empty option
- Fix Oce Element id
- Fix for marquee speed
- Language files update
- Fix plugins css conflict on editor styles
- Flip Box Review
- Image Component Review: 
  add custom link option, fix credits position and styles, add suggestions for image url and use custom_datastore_change_callback
- Fix: get body classes from wrapper component

3.1.3 26-02-05
- Archive Page Structure Implementation
- Single Page Structure Revision
- Fix actions settings on Video component
- Fix Shortcode component migration
- Fix Menu styles
- Fix a typo in columns_gap on Archive Posts component
- theme_colors option implementation
- color_scheme implementation on common settings
- Social_Share component review
- Carousel Component Review
- Theme colors sync on style manager
- COMP VIEW CACHE: Stores rendered GroupViews per compId so they are created only once and re-attached on subsequent selects instead of recreated
- Accordion Component Review

3.1.2 26-02-02
- Theme Options Component implementation
- Review builder theme colors
- Added Sidebar Settings tab with configurable component selection behavior

3.1.1 26-01-30
- Update gjs-row-and-cols plugin
- Implements aspect-ratio and transform-origin on style manager
- Implements --link-color css property
- Implement page component classes on body
- Link css properties implementation on font settings
- Remove id attribute from ajaxified components to avoid duplicates and style conflicts
- link nav style implementation Menu Component 
- Fix _maybe_reflow_map_size() method position on oce script
- Prevent spacing spots from rendering on certain component types
- Icon and Text Fix: add icon prefix on builder context
- Includes Header component files (no used)
- Fix colors on popup containers
- Shortcode Component Review
- Migrate Actions Repeater to single Action

3.1.0 26-01-28
- Review Components Name Convention
- Fix some renamed componentes bugs
- Fix Template_Generator structure

3.0.2 26-01-26
- Single_Page_Structure fixes: make single-main-content droppabe, handle datastore on render and on changes
  make gjs-section draggable to be dropped into single-main-content, set default values on uf fields

3.0.1 26-01-04
- Refactor Core\Frontend\Frontend to have control over registerd styles and scripts
- Fix issue related to inner_wrapper on migrator file
- ultimate_builder.gjs_plugins filter implementation
- Add gjs component type definition for components if not already defined 
- gjsExtendEditor plugin implementation
- mv23_migrator_after_process_component filter implementation
- builder_data implementation on uf groups
- Implement bootstrap and font awesome icons for components blocks
- Fix canvas empty wrappers styles in dark mode
- Add .component theme class to GrapesJS components definition to have a separation between them
- Restore [data-gjs-type="menu"] overflow
- Removed constants: UF_POSTTYPES, PAGE_HEADER_COMPONENTS, CONTENT_BUILDER_*
- uf.ultimate_builder.group_datastore filter and uf.ultimate_builder.save_component hook implementation
- remove private classes and move component-related classes to canvasCss
- builder_component_cleanup js filter hook implementation
- Listing Improvements: LISTING_GAP constant, carousel_id, LISTING_COLUMNS
- Carousel.js implements: .go-to-prev-slide and .go-to-next-slide
- editor.getPreparedFileObject() method, get object from UltimateFields.Field.File.Cache
- Trigger Ultimate Fields updatewhen component-settings tab is selected
- Implements listing_template on Archive_Page
- body_style action change to body_attributes action hook
- Implement 'update-views' event on Image Select to update view externally on builder
- Review Compound Figure>Image component
- single_*_settings implementation
- before/after_posts_filter action hook
- Fix wp link input width inside wysiwyg editor 
- Add scroll animations settings to Page Component
- Normalize Icon_and_Text Component
- Allow additional_classes argument to be extended outside all Compnents
- Template Selector implementation on gjs-section and gjs-container
- Preloader Implementation

3.0.0 26-01-03
-----------------------------------------------------------------------------------------------------
- !IMPORTANT: V.3.0.0: Ultimate Builder Implementation
-----------------------------------------------------------------------------------------------------

2.10.16 26-01-06
- Fix button class specificity using chain classes
- Loops send 'post_template' argument
- Fix undefined COLOR_PICKER of uf library

2.10.15 25-12-15
- filter_post_card_excerpt implementation
- Menu Component Improvement: send context to Nav_Walker Class
- after_adding_%_components hook implementation
- Add pinned-block to woocommerce sidebar

2.10.14 25-11-28
- Fix sidebar padding

2.10.13 25-11-12
- Add background color to search results page
- Fix template sidebar left/right on mobile

2.10.12 25-11-10
- Archive_Page::terms_and_posts_children_content() improved:
  Replaced get_term_children() with get_terms() to shows only immediate children

2.10.11 25-10-20
- Include social share on single document and update translation

2.10.10 25-10-13
- Fix Archive_Page Class to get the correct post type on empty terms archive page
- Keyword post meta implementation on document cpt

2.10.9 25-09-15
- Implements "hide_related_posts" setting on theme options > singles pages

2.10.8 25-09-01
- Fix: uf map.js: Save map state on zoom level change and avoid marker deletion

2.10.7 25-08-29
- Load Flip Box Component before Carousel

2.10.6 25-08-28
- _maybe_reflow_map_size() function implementation on Offcanvas Elements
- Accodion title accepts an url as title image
- UF Fix creation of dynamic property $query
- Fix undefined array key "content" in Row component

2.10.5 25-08-26
- Fix LOGOS_QUANTITY Implementation

2.10.4 25-08-26
- Fix thumbnail in horizontak postcard

2.10.3 25-08-25
- Review Posts Subscription

2.10.2 25-08-21
- Add link to single document image

2.10.1 25-08-20
- Fix common-settings-control not saving when this error happens: unsupported file type color
- _maybe_init_toggleboxes() function implementation on async Offcanvas Elements
- Move post title inside .hentry article

2.10.0 25-08-19
- Several changes to improve Document usage:
  * Dynamic content settings implementation in Core\Posttype\Menu_Item and Nav_Walker
  * Dynamic content implementation in Core\Posttype\Archive_Page
  * dynamic-megamenu.js
  * Document Class improvements
  * Post_Card standarization
  * Post_Card::get_main_taxonomy_terms, Post_Card::get_secondary_taxonomy_terms
  * Post card folder implementation
  * Single document standarization
  * Taxonomy_Breadcrumbs::get_root_term() refactorization
  * TRACK_POSTS_DATA constant removed
  * Filter hooks added:
  * filter_postcard
  * filter_{posttype}_post_type_setting
  * filter_{posttype}_main_taxonomy_settings
  * filter_{posttype}_main_taxonomy_fields
  * filter_related_{posttype}_args
  * Action hooks added:
  * Listing Comp: on_listing_start, on_listing_end
  * Archive - loop: before_loop, on_archive_listing_start, on_archive_listing_end

2.9.3 25-08-11
- Fix password protected page

2.9.2 25-08-08
- Show private content page to logged in users

2.9.1 25-08-05
- Make Document Class extendable
- UF Fix: Remove background color from .uf-file-preview to preview file names correctly
- Fix Sass warnings:
  Legacy JS API warnings
  @import deprecation warnings
  Color functions warnings (lighten, darken)
  Global built-in functions warnings (map-has-key, map-get)

2.9.0 25-08-02
- Migrate Heading Comp. to include add_tagline setting (!use migrator)
- Improve Spacer Comp. settings with suggestions
- Update language files
- Fix Carousel Comp: fade_color can be null

2.8.6 25-08-02
- Fix Gallery Comp to handle no items selected
- Fix Creation of dynamic property warnings in php 8.2+

2.8.5 25-08-01
- Includes animations.sass with spin animation and some fixes in postcard

2.8.4 25-07-31
- Implement USE_DOCUMENT_CPT constant and other improvements
  New Classes: Post_Card, Taxonomy_Breadcrumbs, Posts_Subscription, Track_Posts_Data
- Improve Heading Component: show currentColor as default accent color

2.8.3 25-07-23
- Update editor sass file
- Fix adjust_scroll_position_is_active() function
- Go to slide implementation in carousel.js script
  example <button class="go-to-slide" data-slide="8" data-slider-uid="uniqueId"></button>
- slider_uid setting implementation in Carousel Component

2.8.2 25-07-22
- UF Fix: Select field with taxonomies now preserves hierarchical order in JavaScript
  JavaScript was automatically reordering numeric keys in options object, breaking the hierarchical structure.
  Solution: Convert options from associative array to indexed array of objects to preserve order.
- ULTIMATE_FIELDS_VERSION constants updated to 3.2.0 to serve actualized files

2.8.1 25-07-21
- Fix some issues on uf columns layout

2.8.0 25-07-18
- Migrate Inner Components (!use migrator)
- Standardize migrators descriptions
- Migrate Slider Comp. to Shortcode Component (!use migrator)
- Update .po and .mo files
- Avoid repeated colors in colorpicker palette
- ADJUST_SCROLL_POSITION should be activated via sticky header settings instead of by defining a constant
- UF Feature: Add clear event handler to color picker field
- Migrate Carrusel Comp. to Carousel Component (!use migrator)

2.7.2 25-07-18
- UF Feature: Select field builds hierarchical options for terms with proper indentation

2.7.1 25-07-17
- Standarize Migrators with an abstract class Core\Migrator\Base\Migrate_Components_Settings

2.7.0 25-07-17
- v23ToggleBox 9.0.0: Merge with changes made in github repo: (!use migrator)
  handle style for diferent devices with breakpoints
- set --components-spacing to 24px

2.6.11 25-07-16
- Load animations on DOMContentLoaded
- Load Leaflet styles just in admin

2.6.10 25-07-15
- Remove disable-link-to-embed-conversion script, unexpected behavior in some contexts
- Fix: parse gutter values as integers in TNS slider config
- ADJUST_SCROLL_POSITION and DEBUG_SCRIPTS constants can now be overridden by defining them in child theme
- Fix menu items alignment
- Add grab cursor to .tns-inner

2.6.9 25-07-14
- Improve social share ui
- Fix: use heading-h{x}-line-height settings in sass file

2.6.8 25-07-12
- Gallery Component Improvements: Add gsap marquee, item size, reorder settings

2.6.7 25-07-11
- Fix 3 columns 1/1.5/1.5 width on mobile and add .mobile-1de2-1de2-1
- Social share shortcode improvements: add more_text and more_icon attributes
- Remove margin bottom from spacer component

2.6.6 25-07-10
- Type Scale removed, all typography scale is handled by base font size

2.6.5 25-07-09
- Gallery Component Improvements:
  Translate component, add gallery_type image select, center items on default and carrusel gallery
- Check Video Component Issue: controls setting need to be activated manually
- Heading Component Improvements: add text-wrap: balance and nl2br() function
- .maybe-fix-scroll-position implementation for Accordion Component
- refreshScrollTriggerBreakpoints() implementation on listing and toggleboxes files

2.6.4 25-07-08
- Fix Core\Builder\Template_Engine\Helpers::simplify_values to avoid sending no simplified values
- MOBILE_NAV_STYLE constant implementation
- Background image size settings in commom settings container refactorized from select to text with suggestions
- Set default values on Heading and Listing Components
- 'post__not_in' argument partially implemented on Listing Component, no setting added
- Include slider on PAGE_HEADER_COMPONENTS constant

2.6.3 25-07-07
- Fix Template_Engine\Background: properly handle cases where optional settings are undefined by setting a default value to prevent errors
  alpha, baackground image settings
- --icon-separation implementation in buttons.sass
- Single Page settings: added settings to hide the post title and social share buttons
- Fix social share js implementation
- Horizontal scroll implementation in tab style 1
- Accordion Comp: restrict components by posttype
- Inner Accordion component implementation
- Accordion Component: styles standarization and subtitle implementation
- Accordion Component use bootstrap icon for caret icon

2.6.2 25-07-06
- Heading Component Implementation
- Feat: template engine generate simplified padding/margin styles with CSS shorthand optimization
- Fix: Template_Engine validates border width values against '' instead of using empty() function; values could be 0

2.6.1 25-07-03
- Improve Common Settings Control to handle fields that won't be displayed in the popup container
- Video and Share modals removed
- Fix .sticky-posts-filter class implementation: disable on tablet and mobile
- Width implementation in common settings container
- Gallery improvement: use custom link from wp media folder

2.6.0 25-07-02
- Migrate Offcanvas Elements settings (!use migrator)

2.5.1 25-07-01
- Add support for migrating video_background settings on page_header_settings
- feat: improve GSAP ScrollTrigger integration and AJAX compatibility
  DEBUG_SCRIPTS constant implementation
- .sticky-posts-filter class implementation

2.5.0 25-06-30
- Migrate video component settings (!use migrator)
  Add a checkbox for video controls and expand_on_click setting
- Fix video settings in postcards

2.4.9 25-06-30
- Row Component improvement: gap property now accepts any CSS unit; numeric values are automatically converted to px
- Implement --l/t/m-columns-gap in theme options
- Row component placeholder now uses the columns gap value defined in theme options
- Scroll Animation improvement: add disable_everywhere setting
- Scroll Animation improvement: add gsap.set() initial rules functionality

2.4.8 25-06-27
- Validate column gap to avoid empty CSS values

2.4.7 25-06-26
- Add validation to ensure GSAP is loaded before initializing counter.js

2.4.6 25-06-25
- Add playsinline attribute to playable videos for improved mobile compatibility

2.4.5 25-06-24
- base_font_size option replace --global-font-size selector on Theme_Options\Fields\Typography

2.4.4 25-06-23
- counter.js implementation (GSAP version)
  jquery.waypoints.js script moved to /ignore folder
- Normalize stagger property handling in scroll-animation.js script
- customProperty implementation in ..\Animations\Properties
- Remove wrapper from video background to avoid conflict with .full-height alignment

2.4.3 25-06-21
- Implement --text-xxxl in type scale
- Typography improvements: switch to using em units for better scalability and consistency

2.4.2 25-06-20
- Allow Video component classes to be added from another component definition
- Add width and height to Scroll Animations

2.4.1 25-06-19
- Implement isSingle in MV23_GLOBALS
- Remove placeholder color
- Menu and Testimonials Comp: move text-xs to component definition to be overridable
- Fix: Ensure SVG header logo displays correct height across browsers
- Fix: Prevent sticky header from overlapping content when navigating to anchors

2.4.0 25-06-18
- UF Feature: Add a gallery remove confirm message
- Gallery Comp. Implementation: force_fullwidth_images
- Migrate gallery component settings (!use migrator)
- Fix uf images preview size
- Listing Comp. Implementation: set_post_status

2.3.8 25-06-17
- Implement -none- post action in postcard.js

2.3.7 25-06-16
- Image Comp. Fix: credits can be null
- Fix: Add data-speed to theme_gallery shortcode
- Add Gallery Comp. default values for gallery settings

2.3.6 25-06-14
- Improve Common Settings Control to allow mixing dark scheme with custom color
- Fix: Add data-speed to listing carrusel
- Listing component send count argument to postcard

2.3.5 25-06-13
- Add font_size style formats and filter_*_style_formats
- Implement --text-xxl in type scale
- Allow Image component classes to be added from another component definition
- Implement Core\Builder\Template_Engine\Color for custom color
- Implement filter_accordion_styles_for_accordion_component
- !important: acc-style1 implementation

2.3.4 25-06-11
- Ignore revisions on Migrators
- Add typography_css_vars to Theme Options Manager
- on-migrate-0-4-X-to-0-5-0-start filter implementation
- Implement reusable_section in Core\Frontend\Page the_content method
- Listing component send all arguments to postcard
- Add data-speed to testimonials carrusel

2.3.3 25-06-10
- Columns Layout Field improvement: groups can be duplicated
- Fix _load_textdomain_just_in_time
- Blocks Layout Settings implementation in Carrusel
- Carrusel Comp: autoplayTimeout and speed implementation
- Add margin to button icon

2.3.2 25-06-06
- UF Fix: Limit the amount of times a group can be added script position

2.3.1 25-06-05
- Fix some typography spacing styles
- GSAP Animations fix: set default toggleActions to "play none none reverse" in animation settings
- UF Feature: add set_content_style in wysiwyg field

2.3.0 25-06-04
- Migrate typography options to typography_css_vars (!use migrator)

2.2.5 25-05-28
- Global_Aninations Class implementation in theme options
- Fix undefined repeater dropdown template in theme options
- Add img vertical aligment selector in style formats (tinymce)
- Apply css var properties on .text-color-1
- Fix LISTING_EXPANDER_HEIGHT
- archive_title shortcode implementation
- UF Enhancement: Improved file preview for images with better sizing and background handling

2.2.4 25-05-27
- Fix undefined array key hide_sidebar
- Fix social share modal position

2.2.3 25-05-26
- Feature: Implement clipPath in Core\Builder\Animations\Properties
- Reorder animation properties alphabetically
- Extend_Nav_Menu_Widget Class implementation
- Feature: Implement strokeDasharray and strokeDashoffset in Core\Builder\Animations\Properties
- Filter hooks implementation in loops: filter_listing_postcard_template

2.2.2 25-05-24
- Allow 'Icon_And_Text' component classes to be added from another component definition
- Icon And Text feature: square style
- Action Hooks implementation in Template_Engine: 
  "after_component_wrapper_start", "before_component_wrapper_end"
- Add components action hooks on components that dont use wrapper function
- Remove yoyo from normalized properties in scroll-animations.js
- Improve Common Setting Control to show an indicator when has values
- Improve Common Setting Control to remove empty arrays from animation and actions settings
- Components Wrapper is not anymore a on-demand component
- Inner Wrapper Component implementation

2.2.1 25-05-23
- UF Fix: Show common_settings_wrapper.settings.main_attributes.id in page_module group
- UF Fix: Use a prompt to paste settings between components if navigator is not available
- Feature: Implement overflow in Core\Builder\Animations\Properties

2.2.0 25-05-22
- Migrate timeline group to groups (!use migrator)
- UF fix: Use components library button just in components repeater

2.1.4 25-05-20
- css line height standarization

2.1.3 25-05-17
- Row settings implementation: 2/5 + 1/5 + 2/5 columns width
- Refactor Common Settings position
- Add toggle_actions setting to Scroll Animations
- Add animation_name to Scroll Animations
- Add rule_name to Page_Container group
- Add scaleX, scaleY to Scroll Animations
- Add toggle_class setting to Scroll Animations
- Image Comp. Feature: external image

2.1.2 25-05-16
- Fix scroll animations scripts to work with to() from() and fromTo()

2.1.1 25-05-12
- Use locate_template() to load Components to check for the class in the child theme
- filter_core_button_styles implementation

2.1.0 25-05-09
- GSAP Animations replace ScrollMagic (!use migrator)
- Special title styles wrapper apply to paragraphs
- Fix submit input styles: remove uppercase and add cursor pointer

2.0.6 25-04-25
- Add line height selector in style formats (tinymce)

2.0.5 25-04-24
- Add backcolor to tinyMCE
- Add font weight selector in style formats (tinymce)

2.0.4 25-04-15
- v23ToggleBox 5.8.36: Add delay option to ensure all elements inside are loaded

2.0.3 25-03-21
- Fix settings affected by internazionalization
- Group related migration with a horizontal bar

2.0.2 25-03-20
-----------------------------------------------------------------------------------------------------
- !IMPORTANT: Leaflet Maps Implementation
- ! Use theme-migrator to transform google maps into leaflet maps
- Added Constant: INITIAL_MAP_POSITION => array('lat' => ..., 'lng' => ..., 'zoom' => 12)
- A google api key is needed to load google maps
-----------------------------------------------------------------------------------------------------

2.0.1 25-03-15
-----------------------------------------------------------------------------------------------------
- !IMPORTANT: V.2.0.1: Columns Layout Field replace Column and Inner Column Component
- ! Use theme-migrator to transform columns into rows
- Removed Hook: before_adding_Columns_components
- Removed Hook: before_adding_Inner_Columns_components
- Added Hook: before_adding_Row_components
- Added Hook: before_adding_Inner_Row_components
-----------------------------------------------------------------------------------------------------

1.5.60 25-02-25
- Redirect if author is in the query string
- Avoid user enumeration from the REST API
- Fix undefined params in Manual Listing

1.5.59 25-02-20
- .full-height implementation in common settings
- Fix: Core\Builder::register_popup_containers() to load only on admin screens
- Core\Builder\Common_Settings removed

1.5.58 25-02-19
- PAGE_HEADER_COMPONENTS implementation
- check_slider_background() implementation in Page Module
- Fix responsive settings affected by internazionalization

1.5.57 25-02-14
- Add .qodo folder to .gitignore
- Reorder Listing component settings
- Register pop up containers in Builder Class
- Footer meta box implementation

1.5.56 25-02-13
- Listing structure (view and js) refactorization
- Listing component: Load more posts button icon

1.5.55 25-02-11
- Slider background implementation in common settings
- Common Settings Translation
- Lowers the metabox priority to 'core' for Yoast SEO's metabox

1.5.54 25-02-10
- Fix 2 in listing -default- argument name affected by internazionalization
- Fix Page header -default- argument name affected by internazionalization
- Translate -Leer Más- string

1.5.53 25-02-03
- Fix autoloader to work in childtheme
- Button Comp: add class from attributes settings in link

1.5.52 25-01-31
- Fix Archive_Page::get_archive_post_type() in is_post_type_archive page
- Fix toggle-box.js script: slideDown wasnt adding display block
- Use locate_template() in the autoloader to check for the class in the child theme

1.5.51 25-01-29
- Fix issue related to translation code in cpt admin list
- get_archive_post_type() function implementation in Archive_Page

1.5.50 25-01-23
- Refactorize IS_MULTILANGUAGE constant to avoid error on deactivating Polylang
- Fix listing -default- argument name affected by internazionalization

1.5.49 25-01-10
- Files internazionalization

1.5.48 25-01-09
- OCE Improvements: .sidenav max-width 360px, padding allow any value and better estructure for settings
- Create po - mo files and load text domain
- $theme_path and $theme_uri implementation in Theme_Header_Data

1.5.47 25-01-08
- ADJUST_SCROLL_POSITION constant implementation
- v23ToggleBox 5.8.35: Add _go_to_step() method
- Add styles for: .wpcf7-acceptance:has(.add-wrapper-styles)

1.5.46 25-01-05
- Fix remove_empty_paragraphs() function: dont remove p that hasAttributes to work with cf7

1.5.45 25-01-04
- v23ToggleBox 5.8.34: Add startIndex option to handle the initial active tab index
- --form-ui-color and --table-ui-color css vars implementation

1.5.44 25-01-03
- v23ToggleBox 5.8.33: Add multistep mode

1.5.43 25-01-02
- Fix missing filter index in Listing Component arguments
- remove_empty_paragraphs() js function implementation
- Allow usign default post postcard in cpt archive pages
- Show post type name in archive page header
- Components_Wrapper Component title named to Wrapper
- Components_Wrapper feature: restrict components by posttype
- filter_header_options implementation

1.5.42 25-01-01
- Reorder Button Component Settings
- UF Feature removed: Show filename in repeater group title preview

1.5.41 24-12-30
- Flip Box Comp: allow 'flip-box' component class to be added from another component definition

1.5.41 24-12-27
- --bold-font-weight implementation in Theme Options

1.5.40 24-12-25
- Fix .toggle-box funcionality after ajax refresh on listings
- Fix Listing Component: taxonomy not displaying in data attributte when tax filter is active
- Fix sharer.js to work after ajax refresh

1.5.39 24-12-19
- Horizontal Nav 4 styles implementation in Menu Component
- Implement --accent-colors in .menu-comp
- Fix pdf poster image root in gallery

1.5.38 24-12-18
- Carrusel Comp.: fix controls position

1.5.37 24-12-17
- Add outline to table in editor styles

1.5.36 24-12-12
- CONTENT_BUILDER_SETTINGS constant implementation

1.5.35 24-12-10
- Remove .container from .expander-inner

1.5.34 24-12-05
- Remove text transform uppercase from button
- Force containered page header

1.5.33 24-12-04
- Fix adjust scroll position script to take the header height value direct from the .header

1.5.32 24-11-28
- Move Theme_Migrator UI to a safer place
- Font url implementation in Theme Options - Typography

1.5.31 24-11-21
- lang_switcher shortcode implementation

1.5.30 24-11-18
- Sharer.js implementation

1.5.29 24-11-15
- Accordion CPT removed
- Remove background color from .uf-file-preview for png with white content
- Compile editor sass files
- Fix version nomenclature in common settings control
- Fix: --sticky-header-height starts in 0 to avoid .sticky elements "jumping"
- Fix: remove .header__content padding transition
- Fix: check if page isnt private before filtering the content

1.5.28 24-11-14
- Improve Common Setting Control Margin and Padding values to allow any unit
- Fix .column alignment
- Fix: allow extended background in mobile

1.5.27 24-11-13
- UF layout_control implementation
- data-touch implementation in carrusel and listing components

1.5.26 24-11-04
- Fix: adjutst scroll position in hash in url
- Fix youtube icon in redes sociales shortcode
- Add actions settings to Carrusel Item and use file uf_field type in open-image-popup action

1.5.25 24-10-29
- allow main content to be placed over page header
- Tiktok implementation in rrss

1.5.24 24-10-28
- Partially fix: OCE selector not working inside popup container
  Page header is loading an always hidden OCE selector

1.5.23 24-10-24
- Masonry need to be activated in theme options to be used
- Space around implementation in blocks layout
- mobile-1-1de2-1de2 column width implementation
- Fix layerslider arrows over sidenav
- Items gap implementation in Gallery Component
- v23ToggleBox 5.8.32: Fix togglebox inside togglebox
- Fix css styles for togglebox inside togglebox
- Fix Listing component is showing br separation when pagination is not needed
- fix table selects show behind popup

1.5.22 24-10-21
- MV23_GLOBALS.woocommerce_is_active implementation
- Add page header content type css class
- Use primary color in mail footer

1.5.21 24-10-17
- Fix: dont apply heading typography to b / strong tags
- Fix modal close in testimonial modal
- Feature: Theme Options Manager

1.5.20 24-10-08
- gap implementation in row setings
- remove line break from css tipography rules\n didnt worked in marine farm project
- add filter_style_formats hook

1.5.19 24-10-07
- Fix menu item white space
- Padding implementation in Offcanvas Elements

1.5.18 24-10-04
- Fix Header styles
- Core\Builder Namespace
- Core\Offcanvas_Elements Namespace
- Core\Migrator Namespace

1.5.17 24-09-26
- Toggle button implementation in WooCommerce product categories widget

1.5.16 24-09-24
- Implement open in popup in woocommerce postcard
- Improve get cart items quantity
- fix woo products width in mobile

1.5.15 24-09-23
- Shop header sidebar implementation

1.5.14 24-09-20
- Archive Pages CPT Refactorization
- Standarize postcard 1 y 2
- --static-header-height and --sticky-header-height implementation

1.5.13 24-09-19
- Feat: filter_tab_styles_for_accordion_component
- Fix: Remove !important from icon and text component
- Fix: Reorder Icon Comp. settings and implement horizontal alignment

1.5.12 24-09-18
- Flip Box Component Implementation

1.5.11 24-09-17
- Fix components spacing
- Get theme version from main theme
- Fix common settings object: border dependencies and placeholder in margin
- Implement aspect ratio in Image Component
- Implement aspect ratio in Video Component

1.5.10 24-09-17
- Remove font weight bolder property for b and strong in normalize
- Fix icon in Icon_And_Text Component
- Load all components in Carrusel Component
- Show placeholder if image is not selected in Image Component
- Fix customizer.js location

1.5.9 24-09-16
- BOOTSTRAP_ICONS Implementation
- Add title template to all components in blocks layout
- Implement full_width option on Image Component
- Move pages_settings to page_template_settings
- fitty.js lib removed

1.5.8 24-09-13
- Register post types on after_setup_theme to have a better compatibility with ultimate fields
- Exclude mv23_library_tax from page template settings

1.5.7 24-09-12
- Fix %shared-horizontal-navs-styles: removed max-width property
- MV23_GLOBALS.menu_breakpoint implementation for js
- Core\Theme_Options namespace

1.5.6 24-09-11
- Add b and strong to headings scope in typography settings
- Fix .horizontal-nav-1 item padding
- Remove button hover arrow effect
- Change --component-space-around-y from 15px to 8px
- New menu location: mobile-header-buttons
- Fix --component-space-around-x in mobile
- Implement visibility setting in all components

1.5.5 24-09-10
- Add support for custom fonts
- Fix video background size
- .content-layout__item 100% in mobile
- --sidebar-width css property
- Implement post title in single page
- Set sticky header transparent by default

1.5.4 24-09-09
- Change Menu Breakpoint from 1296px to 896px
- Fix .main-nav width 
- Nav Shortcode
- Minicart Shortcode

1.5.3 24-09-07
- Implement pages settings for single and archives in Theme Options
- Implement post formats, featured video and tags in portfolio CPT
- Implement portfolio post card
- Move post types registration methods to init action
- Include taxonomies in page settings
- Apply text-underline-offset to links
- Implement Portfolio Sidebar

1.5.2 24-09-06
- Add .container controls in theme options
- Fix date archive pages
- Underline Text implementation in tinymce
- expand_on_click option implementation in Image component
- Portfolio CPT has_archive true

1.5.1 24-09-05
- Fix .pinned-block height
- Fix .content_layout need .layout-grid class
- Load login.css from active theme
- Add position: relative to :has(>.cover-all)
- Remove action woocommerce_get_sidebar
- Fix WooCommerce pagination

1.5.0 24-09-04
-----------------------------------------------------------------------------------------------------
- !IMPORTANT: V.1.5.0
- Folders structure refactorization
- Component Settings Open in popup
- Migrator Module.
-----------------------------------------------------------------------------------------------------
- Blocks Layout Settings implementation in Components Wrapper
- Change .uf-group-prototype width in layout
- Responsive implementation in common settings container
- Add alignment and order per device in Columns Settings

0.4.1 24-07-30
-----------------------------------------------------------------------------------------------------
- !IMPORTANT: THEME CUSTOM FIELDS STRUCTURE REFACTORIZATION
- "Layout Column" component is not generated anymore in content layout
- Progress Bar, Progress Circle and Row components are not implemented anymore
- USE_REUSABLE_SECTIONS_AS_PAGE_MODULE Constant implementated as false
- Theme_Custom_Fields\Component Class implemented, Child themes need to extend it to add componentes
-----------------------------------------------------------------------------------------------------
- fix link color in .text-color-1

0.3.4 24-07-18
- Fix materialize inputs height and padding for a better integration with woocommerce

0.3.3 24-07-17
- Materialize sidenav.js improvement: _handleKeydown() method for ESC key
- add pageID to MV23_GLOBALS
- Use ultimate_fields_page_content() in the_content hook filter
- Implement %current-menu-item-styles global style

0.3.2 24-07-16
- Offcanvas Elements Improvement: close on click setting
  - trigger events tab renamed to trigger
- nodeModules_path removed from gulpfile
- Add Offcanvas Elements to actions settings
- Add Offcanvas Element setting to menu item
- menu_item_data apply to all levels

0.3.1 24-07-16
-------------------------------------------------------------------------------------
- !IMPORTANT: MAIN NAV REFACTORIZATION
- Includes a menu component with adaptive-navbar.js
-------------------------------------------------------------------------------------

0.2.2 24-07-11
- Small css modal refactorizations
- delete .open-minicart classes and js
- fix modal data-status loading css
- post-modal css deleted
- Offcanvas Elements Feature merged
- Add Offcanvas Elements to Theme Options Menu

0.2.1 24-07-02
-------------------------------------------------------------------------------------
- !IMPORTANT: Upgrade Materialize to 1.0.0
- all scripts from scripts.js and ultimate-fields moved to modules
- scripts moved to ignore folder:
  counter.js animated.js progress-bar.js slider-de-contemidos.js video-card.js
-------------------------------------------------------------------------------------

0.1.3 24-06-26
- Components Wrapper Comp. Standarization
- Fix :not(.components) that need component-spacing-separator when they have background, border or shadow
- Fix body background color in editor styles

0.1.2 24-06-22
- Set a better version naming convention in readme.txt
- disable_comments_styles global option implementation and comments_area shortcode

0.1.1 24-06-21
-------------------------------------------------------------------------------------
- !IMPORTANT: HEADER CLASS REFACTORIZATION
  - Floating Header Class removed
  - Renamed to Static Header and Sticky Header
  - Header Class getters return array instead of attributes
  - set_additional_classes method removed
  - .hide-static-header && .hide-sticky-header implementation
  - header customization in page settings revised
-------------------------------------------------------------------------------------
- Use css properties to handle all theme colors

23.8.228 24-06-21
- CPT Class Implementation: set_single_template() method

23.8.227 24-06-18
- Fix Video Comp. external source video is treated as a string

23.8.226 24-06-14
- Menu items custom fields revision:
- Separate setting from megamenu
- Fix: uf -> listenForThemeLocations in menu items
- MENU_ITEM_MEGAMENU_LOCATIONS Implementation
- __locations_multilingual_support()

23.8.225 24-06-13
- Add uf hidden input to menu item in order to edit it in a pop up

23.8.224 24-06-12
- Remove full-width styles from post-modal and expander on listing component
- .wpcf7-full-width class

23.8.223 24-06-07
- Components Wrapper Comp. Implementation

23.8.222 24-06-06
- Accordion Comp. fix btn image_size
- Image Comp. fix popable video action

23.8.221 24-05-18
- Check if user is admin before using 'custom_menu_order' filter hook in theme options

23.8.220 24-05-17
- Listing Comp. on_click_post "no actions" implementation
- Listing Comp. small view fixes: layout and pagination

23.8.219 24-05-16
- Support for CUSTOM_TINYMCE_FONTS

23.8.218 24-04-25
- Fix: Map component zoom data-attribute implementation

23.8.217 24-04-19
- Comp. Listing remove limit and slider from gap controls

23.8.216 24-04-17
- CF7_USE_EMAIL_TEMPLATE fixes:
  - use CF7_EMAIL_BUTTON_COLOR for button color
  - use [_site_title] in footer, remove p margins in data table

23.8.215 24-04-04
- Listing Component fix: include pagination wrapper always even if is empty to be filled with ajax

23.8.214 24-04-02
- Show attachment caption in gallery lightbox
- Listing Component fixes: 
  - take in count data-terms on submit
  - move loading css animation from before to after
  - add max-width to post filter
  - check date params to include in main query
  - show load more pagination on submit
- Fix .button class inside columnas simples comp.
- Fix save_as_theme_footer action was showing in all cpts
- Reduce fancybox toolbar middle buttons in mobile
- Use component layout in Content_Layout group

23.8.213 24-03-22
- Button Componente class renamed to .button-comp to avoid css collison with .button
- JQuery Flex Datalist implementation in Text uf field

23.8.212 24-03-21
- Listing Component fix: taxonomies-terms not working in pagination

23.8.211 24-03-17
- Button Comp: .btn--white implementation
- rrss .style4 implementation
- Fix color in main nav current item when is a button

23.8.210 24-03-16
- Url attribute implementation in open_minicart shortcode. Default: cart page

23.8.209 24-03-15
- Fixes: Testimonios Comp. Field show author in title & Items Grid Comp. is not a .component
- Make .cover-all class global
- remove-support-for-pdf-to-embed-convertion class change to disable-link-to-embed-conversion

23.8.208 24-03-08
- WooCommerce Support for: minicart_sidebar and open_minicart shortcode
---------------------------------------------------------------------------------------
!IMPORTANT
- Move .btn pseudo-element from after to before for better integration with WooCommerce
----------------------------------------------------------------------------------------
- Add get_items_cart_qty javascript function
- Fix carrusels controls position in all devices

23.8.207 24-03-07
- Add support for shop_sidebar when woocommerce is active
-------------------------------------------------------------------------------------
- !IMPORTANT: REFACTORIZE DISABLE_PAGE_HEADER_IN
  - Renamed to PAGE_HEADER_IN
  - By default page header just load in pages and archive pages
-------------------------------------------------------------------------------------
- (core/js/container/group.js) Show filename in repeater group title preview 


23.8.207 24-03-06
- Header css fixes: standarize .container width and remove secondary-nav styles
- .modal implementation: data-close-on-click=1
- Add Separador Component to CONTENT_BUILDER_COMPONENTS

23.8.206 24-03-05
- Fix post card tags position
- Fix theme-color-scheme in header and nav

23.8.205 24-03-04
- Gallery Comp. Fix: Add --aspect-ratio css var to carrusel gallery
- admin-styles.css implementation: .one-lined-file-preview class for UF File Field
- add .remove-support-for-pdf-to-embed-convertion css class
- add fancybox options: infinite-false and fullscreen button
- Load overriden variables sass file before variables file

23.8.204 24-03-02
-------------------------------------------------------------------------------------------------------
- !IMPORTANT: Posts Listing Comp. works with '.trigger-post-action' class instead of '.expander-open'
-------------------------------------------------------------------------------------------------------
- Posts Listing Comp. Implementation: show post in popup action
- Page Settings Implementation: page_color_scheme
- scroll-animations: new animated property: background position

23.8.203 24-02-28
- Carussel updates: 
  - tiny slider version 2.9.4 
  - gallery mode implementation
  - touch false in mobile devices
- CSS Fixes: remove expander before and after and remove position relative from post-card
- CSS Implementation: columnas auto + fluid

23.8.202 24-02-27
- Scroll Animation implementations: set_pin and trigger carrusel next/prev
- Carrusel Comp: axis implementation

23.8.201 24-02-23
- Comp. Action Settings refactorization to select image/video popup in field

23.8.200 24-02-22
- Gallery Comp. css Fixes
- Remove Colorbox support from listing expander
- Add .scroll class to editor styles
- Fix javascript related to carrusel in listing and items in expander
- CSS fix: import typography in overriden variables

23.8.199 24-02-21
- Gallery Comp. Implementation: open gallery with a link

23.8.198 24-02-14
- Gallery Comp. Refactorization

23.8.197 24-02-09
- Footer CPT Implementation
- Use CPT Class to register Post Types

23.8.196 24-02-08
------------------------------------------------------------------------------------
- !IMPORTANT: Merge features from childtheme && theme css standarization
------------------------------------------------------------------------------------
- Image/Video Comp. improvements
  - Used embed UF Field type instead of text:type to save external urls
  - Youtube source changed to External source
  - Fix fields dependencies
  - Remove support for $video_background_fields
- Standarize carrusel controls position

23.8.195 24-02-07
- (libs/ultimate-fields/core/js/field/repeater.js) Fix: group opens twice on copy/paste action

23.8.194 24-02-02
- Carrusel Comp. auto height parameter implementation

23.8.193 24-01-26
- Fix: Validate if pll_ function exists before use it
- Fix: .carrusel__item__link styles definition

23.8.192 24-01-25
- Implementation of add_group inside Layout Column
------------------------------------------------------------------------------------
- !IMPORTANT: $GLOBALS['componentes'] implementation
  - edit-components.php file needs to add new components to $GLOBALS['componentes']
  - edit-components-before-content-layout.php file removed
------------------------------------------------------------------------------------
- Implementation of context menu (delete, copy, paste) in layout group
- Accordion Comp. fields reorganization

23.8.191 24-01-24
- Implementation of Layout Column Component in Content_Layout Class
- Balance components's margin top/bottom inside .columnas-simples component

23.8.190 24-01-22
- Add modal close to mobile menu

23.8.189 24-01-19
- Button Comp. Implementation: add icon and icon position setting
- Carrusel Comp. Implementation: add settings fields

23.8.188 24-01-17
- Set better name and description for header_widgets_1

23.8.187 24-01-11
- Add Google Maps Services selector in theme options

23.8.186 24-01-10
- Carrusel js fix: slideBy parameter same as items per device
- Carrusel css fix: control images root
- Add register_custom_fields hook 
  * useful to use Content_Layout Class in other custom field container
- Map component zoom data-attribute implementation

23.8.185 23-12-21
- Use slug in lang switcher shortcode

23.8.184 23-11-29
- Remove sintaxis de tipo de retorno (: void, : int, : string, etc.) in UF Lib

23.8.183 23-11-28
- CF7 not valid message color in text-color-2
- Page Header background color refactorization to allow empty value

23.8.182 23-11-24
- add actions settings to column component

23.8.181 23-11-23
- Gallery css fixes:
  admin: fix select2 show behind modal
  front: fix wp media folder show tiny img in full width
  front: justify-content center
- Remove UF warnings when WP_DEBUG is true
------------------------------------------------------------------------------
- !IMPORTANT FIX: DISABLE_PAGE_HEADER_IN in post result in FATAL ERROR
  when post is in UF_POSTTYPES or CONTENT_BUILDER_POSTTYPES
  - post is removed from UF_POSTTYPES
  - editor is not removed in post
  - if post need to be added to UF_POSTTYPES or CONTENT_BUILDER_POSTTYPES
    remove post from DISABLE_PAGE_HEADER_IN
------------------------------------------------------------------------------

23.8.180 23-11-22
- Use CONTENT_BUILDER_COMPONENTS in accordion component
- Add Listing, Button, HTML Components to CONTENT_BUILDER_COMPONENTS

23.8.179 23-11-21
- Correction in oembed function: ignore links inside href attribute

23.8.178 23-11-09
- Listing Comp. on click post actions implementation
  Refactorization of posts-listing--portfolio1

23.8.177 23-11-07
- Add title_template to scroll animation group

23.8.176 23-10-26
- .columnas-simples__item css change to break in mobile: width:100%;
- add scroll to box option to toggle_box_settings

23.8.175 23-10-19
- include ultimate_fields_page_content() function in admin to work with ajax

23.8.174 23-10-11
- $sidebar-width sass variable
- CONTENT_BUILDER_COMPONENTS constant implementation
- $scroll-width sass variable

23.8.173 23-09-28
- Show layout class in .page-module

23.8.172 23-09-27
- Listing Comp. orderby menu_order implementation

23.8.171 23-09-26
- Separador Comp. unit implementation
- v23ToggleBox.js data-scrollto && data-scrollTop implementation

23.8.170 23-09-25
- Listing Comp. Implementation: WooCommerce special product tags: on_sale, best selling, featured

23.8.168 23-09-22
- Use scroll indicators script just if is enabled

23.8.167 23-09-21
- lib UF -> (core/classes/Field/Select.php) Add add_query_params function to use with terms query

23.8.167 23-09-15
- Listing Comp. fix: validate if some term is selected

23.8.166 23-09-14
- Single Megamenu
- Change Gallery Comp. default values for image and ligthbox size

23.8.165 23-09-07
- Transform document links js-function works in all .single pages
- Listing Component Fixes: Carousel template works with filter and pagination

23.8.164 23-09-06
----------------------------------------------------------------------------
- !IMPORTANT: Listing Component ands posts_filter refactorization
This version works with several taxonomies and terms
----------------------------------------------------------------------------

23.8.163 23-09-05
- Footer Modules Implementation: Portuguese language

23.8.162 23-09-04
- Card Comp. implementations: action and video global settings

23.8.161 23-08-30
- Carussel Comp. Fix: imgs align items center

23.8.160 23-08-25
- Add $container-width css var to use in .extended-bg columns

23.8.159 23-08-23
- Gallery Comp. dosn´t depend on wp media folder plugin
- Image/Video Comp. improvements to detect youtube video id
- Transform document links (.docx, .pptx, .xlsxs) into embed iframe in single page
- utils: get_video_details_from_url( $url ) function implementation

23.8.158 23-08-19
- move video background options to common settings

23.8.157 23-08-07
- Columnas Comp. update video_settings options
- Fixed Header alpha bgc option implementation
- Page Settings alpha bgc option implementation

23.8.156 23-08-05
- Posts Listing Comp. 'portfolio1' Fixes: 
  works with '.expander-open' class
  inner colorbox implementation

23.8.155 23-08-03
- Posts Listing Comp: 'portfolio1' list template implementation
- Listing Comp. fixes
  removed post_terms custom field -> added to LISTING_TAXONOMIES
  filter in listing view: if no term is selected use first taxonomy returned in get_object_taxonomies( $posttype )

23.8.154 23-08-02
- Content Slider carrusel rewind true
- Allow all file types in Uf Gallery Field 

23.8.153 23-08-01
- DEFAULT_COLOR_SCHEME and DEFAULT_TEXT_COLOR implementation

23.8.152 23-07-26
- tns-controls color
- Video Poster Implementation
- New column's width: 1/8 6/8 1/8
- change columnas-simples breakpoint
- use rrss style3 in mobile
- Icon and text component -> horizontal align implementation

23.8.151 23-07-25
- Add / Remove active class on toggle section

23.8.150 23-07-14
- Carrusel Comp. remove align center

23.8.149 23-07-12
- Add action setting that allows show and hide a section
- text-color-2 > h1,h2,...,a color:inherit
- Button Comp: add size setting
- Carrusel Comp standarization
  shared css styles
  allow content layout

23.8.148 23-07-11
- Fix: Post Listing Carrusel data-control-position

23.8.147 23-07-04
- Post Listing Carrusel: set default control position to center

23.8.146 23-06-30
- Fixed v23ToggleBoxModule: preventDefault avoid links execution

23.8.145 23-06-22
- Image/Video Comp. fix video settings defaults

23.8.144 23-06-19
-----------------------------------------------------------------------
- !IMPORTANT: Image/Video Component refactorization
-----------------------------------------------------------------------

23.8.143 23-06-17
- Gallery Comp. fix bugs:
 gallery items order
 orderby options commented -> not working

23.8.142 23-06-16
- Fixed unexpected ',' in gallery comp.

23.8.141 23-06-15
- Listing Component: orderby setting implementation

23.8.140 23-06-09
- Just use the_content filter if is_singular() || is_page()

23.8.139 23-06-07
- Carrusel & Content Slider Comp: navigation buttons standarization

23.8.139 23-06-07
- fix z-index for select2 in popup
- Gallery Component: use wp media folders

23.8.138 23-06-06
- Button Comp: add attributes option

23.8.137 23-06-04
- Content Layout -> look for components view in child theme

23.8.136 23-06-03
- Listing Comp: refactorize posts filter options to have default values
- Listing Comp: clear pagination loading message on error

23.8.135 23-05-27
- V23_ToggleBox version 5.8.30
  _handle_hash_in_url() implementation
  _attach_hashchange_events implementation
  anchors push state and emit an event
- Accordion comp. allow to change item id 
- HTML Component
- Mobile Menú Button: color standarization
- .posts-filter .field-wrapper mobile 100%

23.8.134 23-05-26
- Test button shortcode
- New Button Component
- Add Button Comp. to accordion content layout

23.8.133 23-05-24
- scroll-animations: new animated property: add/remove class

23.8.132 23-05-23
- Carrusel items max height
- Listing Comp: scrolltop setting implementation
- Pinned block setTimeout 1s

23.8.131 23-05-19
- Add .clearfix to wysiwyg format selector

23.8.130 23-05-05
- Improvement: Constant UF_TAXONOMIES

23.8.129 23-04-25
- Validate some vars on initial theme activation

23.8.128 23-03-09
- Transform vimeo urls in iframes

23.8.127 23-03-08
- Mail added to rrss
- (libs\uf\core\js\overlay.js) remove img tag from pop up title

23.8.126 23-03-07
- Add id to main content
- Add id to archive pages
- Listing Component: just show published posts

23.8.125 23-03-06
- Listing Component: offset setting implementation
- Include edit-components.php after Content_Layout initialization

23.8.124 23-03-04
- Use LISTING_%_GAP CONTANTS in Listing Component
- undefined key %_widths_4 correction

23.8.123 23-03-03
- fix scroll-animations: tween element could be the same as trigger element
- scroll-animations improvement: tween element can be inner or outer
- Image / Video Component: allow youtube video
- scroll-animations: new css animated properties: boxShadow, borderRadius, filter

23.8.122 23-02-21
- New Row settings: widths in mobile and tablet for 4 columns
- Search Result basic style

23.8.121 23-02-17
- Use Columnas Simples Comp. in Columnas Internas, just if needed

23.8.120 23-02-15
- New Content Slider Comp. feature: scroll to top
- Use MV23_GLOBALS.headerHeight in pinned blocks

23.8.120 23-02-08
- New Map Componente features: unit height and info window 

23.8.119 23-02-07
- Set loop to false in Slider de contenidos
- Blockquote css refactorization

23.8.118 23-02-06
- Load Columnas Simples in Columnas Internas
- print html instead of string in title

23.8.117 23-02-02
- fix scroll-animations to work with -correct- items

23.8.116 23-02-01
- Include Separardor component in page header content builder

23.8.115 23-01-24
- Listing component: order parameter

23.8.114 22-11-29
- apply width:25% to columns repeater

23.8.113 22-11-28
- general custom fields optimization
- CARD constant
- secciones reusables post type just work with modules
- more-components.php deleted, use edit-components.php
- PROGRESS_BAR and PROGRESS_CIRCLE constants
- fix scroll-animations -> trigger-element array key

23.8.112 22-11-25
- Include post template from child-theme if dosnt exist in parent-theme
- bug: var was missing
- bug: "array key dosnt exist"
- remove console.logs

23.8.111 22-11-23
- Turn off scroll animations in mobile

23.8.110 22-11-18
- Multiple Scroll Animation
- hide line breaks removed from global settings and moved to text editor

23.8.109 22-11-17
- Scroll Animation Settings
- Inner components should have layout1 as default layout
- added: css properties for animations
- megamenu not apply overflow hidden to body

23.8.108 22-10-28
- Modules default layout: layout2
- sass: blockquote class correction 

23.8.107 22-10-18
- video background standarization

23.8.106 22-10-17
- Image / Video Component: default video aspect ratio and autoplay

23.8.105 22-10-12
- Card Component: autoplay video
- vars validation
- Page Module: video background

23.8.104 22-09-01
- v23ToggleBox.js version 6.8.23

23.8.104 30-08-06
- Correction: $page_header->print_slider()

23.8.103 22-08-06
- v23ToggleBox.js version '5.8.27'

23.8.103 22-08-06
- Accordion Component Item: layout content

23.8.102 22-08-06
- Content Layout Class
- vars validation

23.8.101 22-08-05
- correction: Icono & Text show main color 

23.8.100 22-08-04
- Page Title video background
- Columnas Simples item flex-grow
- PAGE_HEADER_CONTENT_BUILDER
- custom_page_header_options
- Page Header print methods
- Listing Compo. $list_template 'carrusel' corrections

23.8.99 22-08-03
- WhatsApp settings in rrss options
- MOBILE_MENU_LOGO Constant
- pinned block script moved to window load

23.8.98 22-07-13
- Accordion Comp. accent color
- template sidebars --> pinned

23.8.97 22-07-12
- post_listing_header() pluggable function

23.8.96 22-07-11
- Content Blocks Editor use componentes reusables
- DISABLE_PAGE_HEADER_IN in woocommerce support
- pluggable functions in woocommerce support

23.8.95 22-07-07
- MODAL_OUT_DURATION Constant

23.8.94 22-07-06
- Carrusel and Listing integration: (+gutter +autoplay)

23.8.93 22-07-05
- custom_page_headers()

23.8.92 22-06-08
- color-picker-enhancement.js load form parent theme
- correction: loading.gif path

23.8.91 22-06-01
- wp_get_active_network_plugins() not working
- Only show woo shortcode when needed

23.8.90 22-05-31
- WooCommerce Support

23.8.88 22-05-27
- COLOR_PICKER_PALETTES CONSTANT use theme main colors
-----------------------------------------------------------------------
- !IMPORTANT: SRC FOLDER STRUCTURE REFACTORIZATION 
-----------------------------------------------------------------------

23.8.87 22-05-25
- listing component: check if first array item is empty
- .pdf-responsive class 
- editor-de-texto.sass

23.8.86 22-05-24
- Implementation of new grid in archive pages and listing component
- pinned block correction
- posts filter implementation in listing component
-----------------------------------------------------------------------
- Important changes in several archives (css clean up, unused files and functions )
-----------------------------------------------------------------------

23.8.85 22-05-23
- Icon and text component -> font-size always (line height problem correction)
- Map height corrections

23.8.84 22-05-10
- CF7_USE_EMAIL_TEMPLATE implementation: error corrections

23.8.84 22-05-10
- IMAGE_THUMB_SIZE constant implementation
- CF7_USE_EMAIL_TEMPLATE constant implementation
-----------------------------------------------------------------------
- !IMPORTANT child themes need to include:
require_once( get_template_directory() . '/inc/functions/utils.php' );
-----------------------------------------------------------------------

23.8.83 22-05-09
- Using / for division outside of calc() is deprecated
- MOBILE_MENU_ [POSITION, WIDTH] constants implementation

23.8.82 22-05-06
- Page Header in 404 page

23.8.81 22-04-29
- Page Settings Metabox apply to PAGE_SETTINGS_POSTTYPES

23.8.80 22-04-28
- Theme My Login Multi Language Support

23.8.79 22-04-27
- (Floating Header Class) consider replace_logo meta 

23.8.78 22-04-20
- (core\classes\Options_Page.php) add_metaboxes hook third param 

23.8.77 22-04-14
- MV23_GLOBALS lang works with pll_current_language()
- Correction in oembed function: pattern dosnt start with whitespace \s

23.8.77 22-03-29
- Correction in oembed function (not convert links to iframe) 

23.8.76 22-03-28
- Accordion changes
- Accordion Comp. sanitize_title() for slug
- Oembed function refactorization to replace url with video in accordion

23.8.75 22-03-18
- facebook share data-hashtag correction

23.8.74 22-03-17
- video modal refactorization: background-color, load empty, empty on close, .zoom-video logic
- Image Component refactorization: select type: video / image

23.8.73 22-03-16
- Theme Optiones Custom Page and reorder theme utilities (CPTS)
- Show posts count in theme options CPT's

23.8.72 22-03-15
- \inc\partials\minipost.php -> thumbnail size: medium

23.8.71 22-03-14
- Icon and text component -> font-size JUST with icon (apparently line height problem in images)

23.8.70 22-03-11
- .sub-menu hover just in header menu

23.8.69 22-01-26
- Map css Height to Min-Height

23.8.68 22-01-18
- WhatsApp - Telegram -> Theme Options

23.8.67 22-01-05
- Content Blocks Container
- Columnas Simples Responsive
- hide editor in product post type
- Theme Options show editor in product

23.8.66 21-11-23
- Accordion Component mobile_template

23.8.65 21-11-22
- Componente Reusable -> get_template_part() instead of get_template_directory()
- lib UF -> (js/container/group.js) localStorage instead os sessionStorage

23.8.64 21-11-19
- Icon_And_Text_Widget corrections: alpha setting and left-icon class
- Megamenu js correction: hide if hover on any item

23.8.63 21-11-17
- video-card.js correction in .zoom-video function 

23.8.62 21-11-13
- Accordion Component -> update js and open first tab implementation

23.8.61 21-11-09
- ultimate_fields_page_content() load in admin for ajax use

23.8.60 21-11-04
- Card Component content_type setting

23.8.59 21-11-02
- Page Header allow empty content when "contenido" is selected
- if LOGOS_QTY == 1 show main_logo in mobile menu
- Components Settings reduced to one tab
- Accordion Icon default to none

23.8.58 21-11-01
- Correction: DISABLE_PAGE_HEADER_IN wasnt working in single.php
- Page Module Visibility

23.8.57 21-10-31
- Image Component

23.8.56 21-10-30
- Modal: empty-on-close Callback

23.8.55 21-10-29
- replace all apply_filters('the_content', $content) by do_shortcode(wpautop($content))
- oembed function to convert youtube links in oembed
- sidebar right/left template

23.8.54 21-10-28
- Corrections in archive page to work with woo
- page class corection to get the correct id in header archive pages
- [posts] query object correction
- archive page exclude_from_search (listings) true
- no-image class in page-header if dosnt have background-img

23.8.53 21-10-27
- Map Component height
- Youtube show play icon
- HEADER_HEIGHT constant for anchors when header is fixed

23.8.52 21-10-22
- Header Class accepts $additional_classes
- floating header .js change in order to get the correct logo img 

23.8.51 21-10-21
- Archive Page Corrections in order to work for "post" posttype
- Page Header Class Implementation
- Accordion: string replace en for titles: (),

23.8.50 21-10-20
- Page Header container change title -> Page Title
- Page Settings Implementation
- Page Class Implementation
- Flickr added to rrss
- wp_body_open() hook implementation
- Header Refactorized
- minor changes: FLOATING_HEADER_BREAKPOINT, carrusel alignment, x-align-on class correction, ...

23.8.49 21-10-14
- HEADER_THEME default CONSTANT
- header.php -> 404 page inherits theme form blog page
- Accordion component tab_style switched to image_select

23.8.48 21-10-07
- Removed icon meta tag from header.php

23.8.47 21-09-23
- Columnas dont open in popup
- title_template configuration for icon and text & Text Editor
- Icon and Text Component -> options re-arranged
- Megamenu delay
- Component doesnt open when added

23.8.46 21-09-22
- GIT Implementation
- Template Part Component CONSTANT
- Icon and text component -> font-size with both icon and image 
- icon shortcode load again for fallback compatibility
- Layout settings load in default settings

23.8.45 21-09-13
- Slider component has layout setting
- Icon and text component -> font-size just if icon element is selected

23.8.44 21-09-09
- Icon_And_Text Alineacion default
- wp_enqueue_style( 'fa-styles', $assets_url . '/assets/css/all.css', array(), THEME_VERSION); 
  removed in admin_stuff

23.8.43 21-09-08
- js pinned-block just if viewport > 768

23.8.42 21-09-07
- if IS_MULTILANGUAGE include idiomas shortocode
- #content min-height: 100vh removed

23.8.41 21-09-06
- Icon_And_Text Component hide icon on mobile

23.8.40 21-09-02
- Icon_And_Text_Widget dont load anymore
- button Icon in wysiwyg editor insert [i name="fa-icon"]
- icon shortcode dont load anymore
- Icon and text alignment changes

23.8.39 21-09-01
- admin scripts and styles always load from root theme

23.8.38 21-08-30
- Single Archive Page redirect to connected term/postyype
- admin-scripts.js enqueue 
- admin-styles correction: map autocomplete address z-index

23.8.37 21-08-28
- Remove Custom Fields Metabox for performance
- Remove Postypes from nav menus
- DISABLE_PAGE_HEADER_IN CONSTANT
- Megamenu Implementation

23.8.36 21-08-27
- Hide editor on post and pages, theme option: show_editor_in
- Reusable Component Single Preview, and show default page header

23.8.35 21-08-26
- Icon and text alignment changes, default=center
- editor styles load from parent in TEST_MODE
- Botones style formats dropdown
- $menu-breakpoint sass var
- header pointer-events: none -> removed
- changes in minipost searchresult and search.php
- PAGE_HEADER_TEXT_COLOR Constant
- removed inputs focus border color

23.8.34 21-08-25
- v23ToggleBox.js v '3.8.24'
- Accordion Component Changes -> css,php
- Columnas Component DO need margin settings (Columnas Internas ?)

23.8.33 21-08-23
- columnas.js and sass correction

23.8.32 21-08-21
- Commented: add_filter( 'the_content', 'mv23_filter_ptags_on_images' );
- Component Separador corrections

23.8.31 21-08-16
- Colorbox -> replace .zoom 

23.8.30 21-08-15
- footer_code action 
- Walker_Nav_Menu correction when is empty: if (is_array($args)) return $output;
- MENU_ITEM_DATA_LOCATIONS constant
- .accordion -> overflow: hidden; border-radius: 4px (?) commented
- Accordion Component View correction: data-desktoptemplate

23.8.29 21-08-14
- Columnas, Columnas Internas Components dont need margin settings
- Card &[style*='border-radius'] overflow:hidden
- Card no add-padding
- global "actions" components setting
- Card Component admin view modifications
- Pushpin implementation on columns
- Pahe Header dosnt load featured image anymore

23.8.28 21-08-13
- Seciones Reusables load "columnas internas"
- Icon and text position center

23.8.27 21-08-12
- Accordion Component can load "secciones reusables"
- define ('ITEMS_GRID', false);

23.8.26 21-08-09
- Columnas Internas Component dosnt have .componente class
- Icon and text -> Text and Icon
- .columnas-1 -> display: grid para evitar margin collapse y overflow:hidden
- define ('CONTENT_SLIDER', false);
- accordion component content -> page

23.8.25 21-08-05
- Segundo Intento de Optimizacion: wp_objects commnted in header, accordion y accordion options
- Page Header Modifications
- Implementation of Archive_Page Class
- Search Page Modifications

23.8.24 21-08-04
- Primer Intento de Optimizacion

23.8.23 21-08-02
- He borrado varios componentes: .... Este podria ser el fin del hombre araña

23.8.22 21-07-31
- header.php modifications: is_post_type_archive() function

23.8.21 21-07-30
- New column's width: 1/2 1/4 1/4 & 1/4 1/4 1/2
- Columnas Internas components delete empty array field & content tab open first 

23.8.20 21-07-26
- Column Component accepts 1 in quantity and video background
- Content slider Component dosnt load columnas simples component

23.8.19 21-07-25
- Refactorization of componentes fields to Repeater Groups
- set define ('WP_POST_REVISIONS', false); in wp-config.php

23.8.18 21-07-21
- css columnas -> .alignment-flex-end > div width:100%
- smooth-anchors.js
- slider component

23.8.17 21-07-20
- Improvement: Icon Settings + image

23.8.16 21-07-19
- Extender columnas laterales

23.8.15 21-07-13
- Row Component is re-added with all components using ini_set('memory_limit','900M'); 

23.8.14 21-07-06
- Row Component is re-added with simple components repeater 

23.8.13 21-07-01
- Fixed: Card setttings position
- Card Component Code'refactorization
- IS_MULTILANGUAGE constant used in footer options

23.8.12 21-06-30
- class .special-title-1 commented
- Improvement: Archive Page Template / options and shortcodes
- Implementation .page-numbers-wrapper in pagination, for ajax filter
- Header Options Container moved to Page Header Container

23.8.11 21-06-29
- Load Icon and Text Widget
- Improvenments: Header options, Page Header can be replaced in child
- Fixed: Card, Accordion and columns fields configuration errors
- Comments template load inside a page module
- Grid items -> components_margin default 0
- Improvements: style formats for tinymce can be edited in child theme

23.8.10 21-06-22
- merge_component_fields() function deleted 

23.8.9 21-06-21
- merge_component_fields() refactorized -> array_merge to array_push 

23.8.8 21-06-20
- Improvement: page header show featured image (with multiply) if page_header_bgi is empty
- Improvement: Constant UF_POSTTYPES

23.8.7 21-06-18
- Fixed "Allowed memory size...": clone $default_settings_order in accordion component

23.8.6 21-06-12
- Improvement: Child Theme can include custom components

23.8.5 21-06-11
- Improvement: Shadows Settings
- Standarization of code in common settings
- Standarization of settings options throught components

23.8.4 21-06-10
- New var: $components-margin
- Improvement: Border Settings

23.8.3 21-06-09
- Sub-Menu improvements: item color
- Header improvements: fixed header shadow, logo'size corrections
- Header improvements: new vars for fixed header background
- Header optipons improvements: replace logo
- Improvement: modify components'margin inside columnas-simples, items-grid and columnas-internas
- Improvement: columnas-simples allows 1 to 12 columns

23.8.2 21-06-08
- Menu improvements: icon, image, item background styles, hide label
- Header improvements: data-theme colors



**************************************************************************************************
NOTES
**************************************************************************************************
21-06-08
- Menu item not sending $_POST[ $data_key ] to Menu_Item'save method 
  verify this downloading original and test in differnte wp versions

21-06-10
- ->required( '/^[0-9]*$/gm', 'Please enter a number.' ) not working when is setted two times



**************************************************************************************************
TO-DO
**************************************************************************************************
- add set_suffix to "number" for borders
- chequear responsive: columnas no shrink?
- revisar todas las funciones donde se usa hex to rgb function
- After migrating to 4.3.0, review and update autocomplete scripts in each child theme.
