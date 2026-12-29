<img src=".github/logo.png" align="right" width="128" alt="XAuth logo">

# XAuthPlayedTime

[![Build](https://github.com/newlandpe/xauth-scope-playedtime/actions/workflows/build.yml/badge.svg)](https://github.com/newlandpe/xauth-scope-playedtime/actions/workflows/build.yml)

A PocketMine-MP 5 bridge plugin that exposes [PlayedTime](https://github.com/supercrafter333/PlayedTime) total and session playtime to [xauthd](https://github.com/newlandpe/xauthd) OAuth2 `GET /user` responses through the [XAuth](https://github.com/newlandpe/xauth-pmmp) Plugin Scope Provider API (`FetchScopesEvent`).

Supports both online players (including live `session_seconds`) and offline players synchronously via `PlayedTimeManager`.

## Requirements

- PocketMine-MP API `5.0.0` (including Axolotl-PM)
- [XAuth](https://github.com/newlandpe/xauth-pmmp) (`FetchScopesEvent`)
- [PlayedTime](https://github.com/supercrafter333/PlayedTime) (PM5)

## Supported Scopes

| Config Key | Default Scope | Type | Description |
| --- | --- | --- | --- |
| `playtime` | `playtime` | `object` | Playtime snapshot: `total_seconds`, `formatted`, `breakdown` (`years`, `months`, `days`, `hours`, `minutes`, `seconds`), and `session_seconds` (`?int`). |
| `seconds` | `playtime:seconds` | `int` | Total played time in seconds. |

If the player has no recorded playtime yet, the requested scopes are omitted.

## Configuration

`plugin_data/XAuthPlayedTime/config.yml`:

```yaml
# Configure which OAuth2 scopes are exposed by XAuthPlayedTime.
scopes:
  playtime:
    enabled: true
    name: "playtime"
  seconds:
    enabled: true
    name: "playtime:seconds"
```

## Installation

Install the PlayedTime scope extension on your server by following these steps:

1. Ensure `XAuth` and `PlayedTime` are installed on your server.
2. Place `XAuthPlayedTime.phar` into your `plugins/` directory.
3. Restart the server and adjust `plugin_data/XAuthPlayedTime/config.yml` if needed.
4. Register the matching scope names in your `xauthd` OAuth2 client configuration.

## Contributing

Contributions are welcome and appreciated! Here's how you can contribute:

1. Fork the project
2. Create your feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

Please make sure to update tests as appropriate and adhere to the existing coding style.

## License

This project is licensed under the CSSM Unlimited License v2.0 (CSSM-ULv2). Please note that this is a custom license. See the [LICENSE](LICENSE) file for details.
