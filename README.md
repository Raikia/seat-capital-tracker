# SeAT Capital Tracker

Capital Tracker is a SeAT plugin for tracking capital and supercapital pilots, hulls, locations, and doctrine readiness.

It is built for corp and alliance staff who need a quick answer to questions like:

- Which characters can fly capitals?
- Which pilots actually have hulls?
- Where are those hulls parked?
- Which ships are currently boarded?
- Which fits match doctrine, and what needs to change when they do not?

The plugin uses data SeAT already has from ESI. It does not replace SeAT assets, skills, or fittings; it pulls the capital-specific pieces into one dashboard.

## Features

- Track one or more corporations and alliances.
- Show capital-capable characters in a readiness matrix.
- Show owned capital hulls and currently boarded capital ships.
- Separate normal capitals from supercarriers and titans with an extra permission.
- Identify dreadnoughts as HAW, anti-cap, mixed, or unknown based on fitted weapons.
- Show hull parking by system.
- Show a pilot-level doctrine readiness summary.
- View current ship fits in an EVE-style fitting viewer.
- Manage doctrine fits from EFT text or saved character fittings.
- Link doctrines from the `cryptatech/seat-fitting` plugin when it is installed.
- Compare current fits against doctrine fits.
- Export missing or mismatched items in EVE multi-buy format.
- Use Fleet Helper to paste a fleet list, find the matched accounts, and pick one capital option per pilot.
- Export selected Fleet Helper choices for in-game chat or fleet notes.
- Cache the dashboard with an hourly SeAT job so normal page loads stay fast.
- Show when the dashboard snapshot last refreshed.

## Data Freshness

Capital Tracker shows what SeAT knew when the dashboard snapshot last refreshed.

The plugin queues a SeAT job every hour to rebuild the dashboard data. The dashboard also has a **Refresh Now** button for admins who want to queue a new snapshot immediately.

If a character's assets, skills, location, or current ship have not refreshed recently, the dashboard can still be stale. The top of the dashboard shows when the cached snapshot was built; the underlying data still depends on SeAT's normal ESI refreshes.

If a ship is missing, a fit looks wrong, or a location seems off, check the character's SeAT refresh status first.

## Permissions

The plugin adds three permissions:

- `seat-capital-tracker.view` - view the dashboard
- `seat-capital-tracker.settings` - manage tracked groups and doctrine fits
- `seat-capital-tracker.see_supercaps` - view supercarrier and titan data

Users without the supercap permission can still use the capital dashboard, but supercarrier and titan details are hidden.

## Installing

Install it like a normal SeAT plugin:

```bash
composer require raikia/seat-capital-tracker
php artisan migrate
php artisan optimize:clear
```

For Docker installs, run the commands inside the SeAT container and restart SeAT:

```bash
docker compose exec front composer require raikia/seat-capital-tracker
docker compose exec front php artisan migrate
docker compose restart front worker scheduler
```

After installing:

1. Grant the Capital Tracker permissions in SeAT roles.
2. Open `Capital Tracker -> Settings`.
3. Add the corporation or alliance you want to track.
4. Add doctrine fits if you want doctrine matching.
5. Queue the first dashboard refresh with `php artisan seat-capital-tracker:refresh`, or use **Refresh Now** on the dashboard.
6. Open the dashboard.

## Updating

```bash
composer update raikia/seat-capital-tracker
php artisan migrate
php artisan optimize:clear
```

For Docker:

```bash
docker compose exec front composer update raikia/seat-capital-tracker
docker compose exec front php artisan migrate
docker compose restart front worker scheduler
```

## Refresh Job

Capital Tracker registers a SeAT schedule for:

```bash
php artisan seat-capital-tracker:refresh
```

That command queues a unique dashboard refresh job. The job rebuilds the cached dashboard snapshot, syncs linked seat-fitting doctrines, and keeps the previous completed snapshot available while the new one is running.

## Doctrine Fits

Doctrine fits use normal EFT format. Paste the fit from EVE, load one from a character saved fitting, or link a doctrine from the seat-fitting plugin.

Linked seat-fitting doctrines stay linked. When a source doctrine or fitting changes in seat-fitting, Capital Tracker refreshes the imported capital and supercapital fits.

Cargo is shown in the fitting viewer, but doctrine match percentage is based on the fitted ship: high slots, medium slots, low slots, rigs, drones, and fighters.

A fit is considered doctrine when it matches at least 70%.

## Notes

Supercapital data is sensitive. Keep `seat-capital-tracker.see_supercaps` limited to people who should actually see those hulls and locations.

This plugin is meant as an operational view, not a source of truth separate from SeAT. If SeAT does not have the data, Capital Tracker cannot show it.
