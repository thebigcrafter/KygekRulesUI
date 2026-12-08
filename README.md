# KygekRulesUI

[![Build](https://github.com/thebigcrafter/KygekRulesUI/actions/workflows/build.yml/badge.svg?branch=main)](https://github.com/thebigcrafter/KygekRulesUI/actions/workflows/build.yml)
[![Latest release](https://img.shields.io/github/v/release/thebigcrafter/KygekRulesUI)](https://github.com/thebigcrafter/KygekRulesUI/releases)
[![Downloads](https://img.shields.io/github/downloads/thebigcrafter/KygekRulesUI/total)](https://github.com/thebigcrafter/KygekRulesUI/releases)
[![License](https://img.shields.io/github/license/thebigcrafter/KygekRulesUI)](LICENSE)
[![Discord](https://img.shields.io/discord/1087729577004122112?label=Discord&color=5865F2&logo=discord)](https://discord.gg/PykBfE2TZ9)

> [!IMPORTANT]
> Since version `2.2.3`, thebigcrafter's KygekRulesUI plugin is tailored mainly to work with the [Axolotl-PM](https://github.com/axolotl-pm/PocketMine-MP) server software. Plugin support on other post-PMMP forks are not guaranteed nor endorsed by thebigcrafter; if you would like to expand support into other post-PMMP forks, consider forking the [*`PM5-PMMP`*](https://github.com/thebigcrafter/KygekRulesUI/tree/pm5-pmmp) branch (which will bring you back to the original PMMP 5 version) into a new repository.

## Requirements

- PHP 8.4.
- Axolotl-PM API 5.0.0 minimum, with compatibility checked through PocketMine-MP release 5.52.0.

# 📖 About

An Axolotl-PM plugin that shows your server rules in a form. To open KygekRulesUI, type `/rules` in chat.

# 🧩 Features

- Easy to use (you can set the `title`, `content` and `button` in the `config.yml`)
- No need to restart, config will automatically get reloaded every time the `/rules` command gets executed!
- Use `{player}` to display player name
- Use `§` as formatting codes
- Use `\n` to break into a new line
- Change command description to suit your server
- Supports command aliases
- Optional inventory item that opens the rules form, with a configurable item type and slot
- FormAPI plugin is not required
- Automatic plugin update checker on server startup

# ⬇️ Installation

1. Download a release from [GitHub Releases](https://github.com/thebigcrafter/KygekRulesUI/releases). Use an older release only when investigating a compatibility issue.
2. Put the .phar file to the `plugins` folder.
3. Restart Axolotl-PM.
4. Open the `config.yml` file in the `plugin_data/KygekRulesUI` folder to edit the form and optional inventory item settings (NEVER TOUCH THE `config-version`!).
5. Join the server and type `/rules` in the player chat.
6. Done!

The inventory item is enabled by default. Set `inventory-item.enabled` to `false` to disable it. Choose a PocketMine item identifier in `inventory-item.item` and a player inventory slot from `0` to `35` in `inventory-item.slot`. The plugin leaves occupied slots unchanged.

# 🛠️ Development

Install the locked Composer dependencies and use DevTools to package and validate the plugin PHAR. The packaging metadata resolves the pinned FormsUI and Hydrogen virions; user-facing documentation does not need to repeat a builder release version.

```sh
composer install
```

# 📜 Commands & Permissions

| Command | Default Description | Permission | Default |
| --- | --- | --- | --- |
| `/rules` | Server rules in UI form | `kygekrulesui.rules` | true |

💡 Tips:
- Command description can be changed in `config.yml`. You can also add command aliases in `config.yml`.  
- Use `-kygekrulesui.rules` to blacklist the `/rules` command permission to groups/users in PurePerms.

# 🚢 Other Versions

- [Nukkit](https://github.com/KygekTeam/KygekRulesUI-Nukkit)

# ⚖️ License

Licensed under the [GNU General Public License v3.0](https://github.com/thebigcrafter/KygekRulesUI#GPL-3.0-1) license.
