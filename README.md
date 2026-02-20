# DashboardTextBoxes

Adds configurable text box widgets that can be placed on Matomo dashboards.

> **Warning**
>
> This plugin is experimental and was coded using [Claude Code](https://claude.ai).
> It is provided without any warranty regarding quality, stability, or performance.
> This is a community project and is not officially supported by Matomo.

## Description

DashboardTextBoxes lets super-administrators define up to 6 text box widgets (title + content)
via the plugin settings page. Each widget can then be added to any Matomo dashboard by any
user who has at least View access. Useful for team announcements, instructions, or contextual
notes directly inside Matomo.

## Requirements

- Matomo >= 5.0
- PHP >= 8.1

## Installation

### Manual Installation
1. Download the latest release from GitHub
2. Extract to your `matomo/plugins/` directory
3. Activate the plugin in Administration > Plugins

## Configuration

Go to **Administration > Plugin Settings > DashboardTextBoxes** to set the title and content
for each of the 6 available text boxes. Only super-administrators can edit the content.

## License

GPL v3+. See [LICENSE](LICENSE) for details.
