=== Tag Cloud Widget ===
Contributors: Waterloo Plugins
Tags: tag cloud, tag, tags, cloud, widget, sidebar
Requires at least: 3.3
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

A tag cloud widget with links to your tag pages

== Description ==

Tag Cloud Widget adds a simple tag cloud widget that you can use anywhere on your blog. This plugin looks at all your tags and displays them in a widget. The more times a tag is used, the larger the tag is.

Each tag is a link to the tag page (e.g. http://your-site.com/tag/your-tag). This will help with SEO.

You can limit the number of tags in the widget settings, or add the cloud to any page with `[tag_cloud_widget number="30"]`.

== Installation ==

This section describes how to install the plugin and get it working.

= Using The WordPress Dashboard =

1. Navigate to the 'Add New' in the plugins dashboard
2. Search for 'tag-cloud'
3. Click 'Install Now'
4. Activate the plugin on the Plugin dashboard

= Uploading in WordPress Dashboard =

1. Navigate to the 'Add New' in the plugins dashboard
2. Navigate to the 'Upload' area
3. Select `tag-cloud.zip` from your computer
4. Click 'Install Now'
5. Activate the plugin in the Plugin dashboard


== Frequently Asked Questions ==

= Will this help with SEO? =

Yes, Google's bots can now run Javascript. This means that it will be able to crawl the links in the tag cloud. This will increase the number of inbound links on your blog and improve your SEO.

== Screenshots ==

1. Sample tag cloud
2. Widget options

== Changelog ==

= 1.1.0 =
* New [tag_cloud_widget] shortcode, including for block themes
* New option to limit the number of tags
* Tags are real links even without JavaScript
* Fixed a JavaScript error that left the widget empty
* Fixed tag names containing characters such as &
* Scripts and styles are only loaded when the widget is used

= 1.0 =
* Initial release
