=== Disable Self Pingbacks ===
Contributors: carlosmr96
Donate link: https://www.paypal.me/carlosmr96/5
Tags: administration, utility
Requires at least: 6.0
Stable tag: 0.1.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Prevent pingbacks to URLs belonging to this WordPress site.

== Description ==

Matches the home URL host, effective port and directory boundary. External hosts, sibling directories in subdirectory installs and different ports are preserved. Does not remove existing pingbacks or disable external pingbacks.

No external services, tracking, front-end CSS or JavaScript. Independent plugin; no shared runtime is required. English and Spanish interface catalogs are included.

== Installation ==

1. Upload this plugin directory to wp-content/plugins, or install its ZIP from Plugins > Add New > Upload Plugin.
2. Activate it.
3. No settings are required.

== Frequently Asked Questions ==

= Is this a published release? =

No. This is a local development draft. The directory slug and availability have not been approved by WordPress.org.

= Does it support every theme and plugin? =

It uses standard WordPress APIs. Custom output and upload pipelines can bypass those APIs. Test on a staging site first. Multisite network activation and network-wide uninstall are not yet validated.

== Changelog ==

= 0.1.0 =
* Initial local development version.
