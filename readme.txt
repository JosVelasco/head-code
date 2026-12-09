=== Head Code ===
Contributors: josvelasco
Tags: head, meta tags, analytics, verification, block themes
Requires at least: 6.2
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 0.1.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

One field in Settings › General for code in your site's <head>. Works with any theme, including block themes.

== Description ==

Block themes have no `header.php`, so adding a verification meta tag or an analytics snippet means editing `functions.php` or installing a large plugin.

Head Code adds one field to **Settings › General**. Whatever you put there is printed in the `<head>` of every front-end page.

* **No new menus, no upsells.** One field, on a screen you already know.
* **Theme independent.** The code is saved as a site option, so it stays when you switch themes or reset styles.
* **Safe for your admin.** The code is only printed on the front end. If a snippet breaks your site, wp-admin still loads and you can fix it.
* **Respects permissions.** Only users who can post unfiltered HTML see or change the field. On multisite that means Super Admins only, and nobody when `DISALLOW_UNFILTERED_HTML` is set.

= Why so small? =

Head Code started as a pull request for Gutenberg ([#74711](https://github.com/WordPress/gutenberg/pull/74711), for issue [#52091](https://github.com/WordPress/gutenberg/issues/52091)). It was closed because Core has left this to plugins so far, and the issue had little feedback. This plugin is that proposal, kept as small as something Core could ship. If you use it, say so on the issue.

= Why isn't it in the plugin directory? =

The WordPress.org directory no longer accepts new plugins that let you add arbitrary JavaScript or CSS, so Head Code is only available on GitHub. The Plugins Team would only consider a version limited to metadata such as verification tags, which would leave out analytics scripts. The [update on #52091](https://github.com/WordPress/gutenberg/issues/52091#issuecomment-7561573745) explains more.

== Installation ==

1. Download `head-code.zip` from the [latest release](https://github.com/JosVelasco/head-code/releases/latest).
2. Go to **Plugins › Add New Plugin › Upload Plugin**, choose the zip, then install and activate it.
3. Go to **Settings › General**.
4. Paste your code in **Head code** and click **Save Changes**.

== Frequently Asked Questions ==

= Where is the code printed? =

In `wp_head` at priority 102, right after the Additional CSS from the Customizer or the Site Editor. It isn't printed in wp-admin.

= Can I set it from WP-CLI? =

Yes: `wp option update head_code '<meta name="example" content="1">'`

= What about the footer or the body? =

Not yet. Most snippets (verification tags, analytics loaders) belong in the head. If you need more, open an issue on GitHub and explain your use case.

= What happens when I delete the plugin? =

The `head_code` option is removed.

== Changelog ==

= 0.1.0 =
* First release.
