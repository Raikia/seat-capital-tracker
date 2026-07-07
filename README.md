# SeAT Capital Tracker

Capital Tracker is a SeAT 5 plugin for keeping an eye on capital and supercapital readiness across a corporation or alliance.

It answers the questions capital groups usually care about:

- Who can fly capitals?
- Who actually owns one?
- Where is the hull?
- Is the character sitting in it right now?
- Does the character have Jump Drive Calibration V?
- Is the hull close to one of our doctrine fits?

The plugin is meant for internal fleet, logistics, and leadership use. It does not try to replace SeAT assets or fittings. It pulls the useful capital-specific pieces into one place.

## Features

### Pilot readiness

The dashboard lists tracked characters and shows capital readiness by ship class. Characters are included when they can fly at least one tracked capital class.

Supported groups include:

- Carriers
- Force auxiliaries
- Dreadnoughts
- Freighters
- Jump freighters
- Supercarriers
- Titans

Supercarrier and titan details are protected by a separate permission.

### Hull tracking

The hull table shows capital assets owned by tracked characters, including the ship name, type, owner, location, current fit, and doctrine status.

The plugin checks both normal assets and the character's current ship. That matters for supercapitals, since they are often boarded instead of sitting as a normal asset.

For dreadnoughts, Capital Tracker also labels the hull as HAW, anti-cap, or mixed based on the high-slot weapons it sees fitted.

### Fitting viewer

Capital Tracker includes an EVE-style fitting view for hulls and doctrine fits. It groups fitted modules, rigs, fighter bays, cargo, fleet hangars, fuel bays, and other asset locations using SeAT asset flags.

### Doctrine fits

Doctrine fits are managed from the settings page. You can add them by pasting EFT format or by loading a saved fitting from one of your SeAT characters.

Saved fittings are converted into normal EFT format, for example:

```text
[Nidhoggur, Solo Niddy]
Drone Damage Amplifier II
Imperial Navy Multispectrum Energized Membrane

Republic Fleet Warp Disruptor
Drone Navigation Computer II

'Vehemence' Compact Large EMP Smartbomb
Fighter Support Unit II

Capital Trimark Armor Pump I

Templar I x17
Nanite Repair Paste x250
```

Doctrine matching is based on currently fit high, medium, low, rig, fighter, and drone bay items. Cargo is shown in the fitting viewer, but it is not counted toward the doctrine match percentage.

The best matching doctrine is selected automatically. A hull is considered doctrine when it matches at least 70%.

### Doctrine comparison

When a doctrine exists for a hull type, the hull table includes a comparison button. The comparison view shows the doctrine fit next to the current fit, then breaks down the differences:

- Correctly fit items
- Modules in the wrong location
- Missing items
- Mismatched item quantities
- Extra items

Missing and mismatched items can be exported in EVE multi-buy format.

### Tracking settings

The settings page lets you choose which corporations or alliances to track. Only characters in those groups are shown on the dashboard.

## Permissions

Capital Tracker registers three SeAT permissions:

- `seat-capital-tracker.view` - view the dashboard
- `seat-capital-tracker.settings` - manage tracked corporations, alliances, and doctrine fits
- `seat-capital-tracker.see_supercaps` - view supercarrier and titan readiness, doctrines, hulls, and locations

Give `see_supercaps` only to people who should be able to see supercapital information.

## Requirements

- SeAT 5
- PHP and Laravel versions supported by your SeAT install
- SeAT character skills, assets, location, and ship data enabled for the characters you want to track

Capital Tracker uses the data already pulled into SeAT. If a character's assets, current ship, skills, or location are stale in SeAT, the tracker will be stale too.

## Installation

Run these commands from the root of your SeAT installation.

```bash
composer require raikia/seat-capital-tracker
php artisan migrate
php artisan optimize:clear
```

If your SeAT install runs in Docker, run the same commands inside the SeAT container. For example:

```bash
docker compose exec front composer require raikia/seat-capital-tracker
docker compose exec front php artisan migrate
docker compose restart front worker scheduler
```

After installation:

1. Go to SeAT's role management page and grant the Capital Tracker permissions.
2. Open `Capital Tracker -> Settings`.
3. Add the corporation or alliance you want to track.
4. Add doctrine fits if you want doctrine matching.
5. Open `Capital Tracker -> Dashboard`.

## Updating

From the root of your SeAT installation:

```bash
composer update raikia/seat-capital-tracker
php artisan migrate
php artisan optimize:clear
```

For Docker installs, run the commands in the container and restart SeAT:

```bash
docker compose exec front composer update raikia/seat-capital-tracker
docker compose exec front php artisan migrate
docker compose restart front worker scheduler
```

## Notes

Capital Tracker only shows what SeAT knows about. If a hull or fit looks wrong, first check that the character's ESI data has refreshed in SeAT.

Supercapital data is intentionally hidden unless the user has the `seat-capital-tracker.see_supercaps` permission.
