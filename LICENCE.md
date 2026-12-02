# GTA 5 Online Bot

https://testtetstest.com

Free GTA 5 Online Bot for Windows, macOS and Linux. This launcher and client gives you a clean menu for the game, updated 2026 and easy to run on any desktop.

## Business Planner
Plan and track your GTA 5 Online businesses in one place. The Business Planner organizes supplies, stock and sale timing so you spend less time guessing and more time earning in the game.

## Menu Toggles
Flip features on and off from a single in-game menu. Menu Toggles keep the GTA 5 Online Bot simple to control with quick switches for every option in the client.

## Vehicle List
Browse a full Vehicle List inside the bot. The Vehicle List shows the cars, bikes and aircraft in GTA 5 Online so you can pick what you want without leaving the menu.

## Free and cross-platform
The GTA 5 Online Bot is free to use. It runs on Windows, macOS and Linux through the same launcher, so the client feels the same on every system. Updated 2026 for the current game.

## More on GTA 5 Online

Search pages for **GTA 5 Online** usually mix the same words: free GTA 5 Online launcher, GTA 5 Online client, GTA 5 Online menu, GTA 5 Online trainer, GTA 5 Online loader, GTA 5 Online mod menu, Windows, macOS and Linux. This note uses those words on purpose and then says what is actually here: Business Planner, Menu Toggles, Vehicle List. Nothing in the list is a second game. If the query was "GTA 5 Online launcher" or "GTA 5 Online client 2026", the matching line is the About text at the top.

The longer copy below is for the same search. People also type "GTA 5 Online free", "GTA 5 Online download", "GTA 5 Online working 2026", "GTA 5 Online updated", "GTA 5 Online for Windows 10", "GTA 5 Online for Windows 11". The page answers with the same three functions, the same build id, and the same preset table, so the words and the sample stay tied together.

Read it as a notes page. **GTA 5 Online** is the game. **Business Planner, Menu Toggles, Vehicle List** are the functions. The configs under the line are the sample those functions use. Tags, questions and the changelog repeat the names so a search for one function still lands on this GTA 5 Online page.

## Functions

Functions for GTA 5 Online:

- **Business Planner.** Bunker, nightclub and warehouse list.
- **Menu Toggles.** Session toggle list for GTA Online.
- **Vehicle List.** Garage and weaponized vehicle notes.

## Code and configs

### Profile

```json
{
  "repo": "gta5online-bot-2026",
  "build": "8q8g-2d6880",
  "channel": "preview",
  "game": "GTA 5 Online",
  "overlay": {
    "hotkey": "F8",
    "scale": 1.25,
    "opacity": 0.62,
    "tick_ms": 44
  },
  "modules": {
    "business_planner": {"enabled": true, "weight": 5},
    "menu_toggles": {"enabled": true, "weight": 8},
    "vehicle_list": {"enabled": true, "weight": 4}
  },
  "local_api": "http://127.0.0.1:47379/status"
}
```

### Loader

```python
# configs/load_profile.py  — build 8q8g-2d6880
import json
from pathlib import Path

PROFILE = Path("configs") / "gta5online-bot-2026.json"

def load_profile(path=PROFILE):
    return json.loads(path.read_text(encoding="utf-8"))

def active_modules(data):
    mods = data.get("modules") or {}
    return [key for key, cfg in mods.items() if cfg.get("enabled")]

if __name__ == "__main__":
    profile = load_profile()
    wanted = {"business_planner", "menu_toggles", "vehicle_list"}
    turned_on = [item for item in active_modules(profile) if item in wanted]
    print("GTA 5 Online preview", profile.get("build", "8q8g-2d6880"))
    print("on:", ", ".join(turned_on) or "none")
```

### Local ini

```ini
; gta5online-bot-2026.ini  — do not commit local overrides
[overlay]
hotkey=F8
scale=1.25
opacity=0.62
tick_ms=44

[safety]
read_only=true
writes_game_files=false
client_version_pin=1.5.6

[notes]
build=8q8g-2d6880
genre=open
```

### Layout

```text
gta5online-bot-2026/
  LICENCE.md
  configs/
    gta5online-bot-2026.json
    gta5online-bot-2026.ini
  notes/
    3y6qm-patch.txt
```

### Changelog

- `4fe8093` split casual and ranked preset files — Vehicle List
- `5408cf8` document the local status endpoint — Vehicle List
- `811c4b4` rename preset slots — Menu Toggles
- `5cc99d4` drop unused menu page — Business Planner
