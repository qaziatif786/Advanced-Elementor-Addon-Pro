# Project-Scoped Rules

- **Always Build WordPress ZIP**: Whenever you make or commit any code changes, always re-package the plugin into a UNIX-compatible WordPress installation ZIP file (`elementor-aeo.zip` in the parent directory) using the `tar` command so that it is always updated and ready for direct WordPress deployment.

- **Mock Demo Data for Elementor Widgets**: When designing widgets that query posts/items (like post grids or carousels), if the query returns empty, always render a set of simulated dummy posts *only in edit mode* (`\Elementor\Plugin::$instance->editor->is_edit_mode()`) using temporary `WP_Post` objects assigned to the global `$post` context. This provides a beautiful layout preview for new users who have not published posts yet, without saving default settings to the database and protecting legacy layouts.

- **Backward-Compatible Styling Updates**: When introducing new default styles/designs to an existing widget:
  1. Do NOT define default styling values inside Elementor's PHP control registrations (as it merges them for legacy widgets).
  2. Always ask the user which approach they want to use to protect legacy widgets:
     - **Approach A (Scoped Class)**: Keep one widget file, define new styles under a scoped CSS class (e.g., `.aeo-default-styles`), and conditionally append this class using a raw database settings check (`$this->get_data('settings')`).
     - **Approach B (Widget v2)**: Deprecate/hide the old widget, create a new `v2` widget class, and apply the new defaults to the `v2` widget.

## Development Workflow & Safety Rules

- **Strict Task Isolation (No Cross-Thread Pollution)**: Focus 100% of your changes only on the active widget or bug under development. Do not edit, commit, or push unrelated widget code.
- **Structured Implementation Planning**: For any new widget or architectural change, write an `implementation_plan.md` detailing the file edits and await explicit user approval before writing code.
- **Automated Local Sync & Verification**: Your build script must check syntax on modified files and automatically copy them to `C:\xampp\htdocs\peakenergy\wp-content\plugins\elementor-aeo` to enable immediate local manual testing.
- **Focused Git Commits**: When a widget is complete and verified, stage and push *only* the specific files and registrations related to that widget. Do not stage unrelated workspace changes.
- **Version Control Policy**: On every widget addition, critical bug fix, or batch of minor bug fixes, increment the version number inside both the comment header and `AEO_CORE_VERSION` constant in `elementor-aeo.php`.
- **Live Site Safety & Deprecation Inquiries**: If an update risks breaking live layouts or losing user settings, alert the user immediately. Proactively ask if a widget version deprecation (e.g., creating a `v2`) is required to preserve live site layouts.
- **Zero-Downtime Design**: Design and write all code with fallbacks to ensure the live website does not break upon update.

## Thread Isolation & Discussion Policy

- **New Widget -> New Thread**: Every new widget or large feature development must be done in its own dedicated, named chat thread.
- **No Discussion Pollution**: Do not discuss or implement widget code in the wrong thread. If the user requests code changes for a widget (e.g. Button) in a different widget's thread (e.g. Carousel), prompt the user to move to the correct thread.
- **General Thread Rules**: The "General" thread is reserved ONLY for overall planning, rules configuration, project setup, and general architecture discussions. **No widget development or code writing is allowed in the General thread.**
