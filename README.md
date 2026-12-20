# Starlight Notices

[![License: GPL v2+](https://img.shields.io/badge/License-GPLv2%2B-blue.svg)](https://www.gnu.org/licenses/gpl-2.0)
[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759b.svg?logo=wordpress)](https://wordpress.org/)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4.svg?logo=php)](https://www.php.net/)
[![Release](https://img.shields.io/badge/version-2.8.1-green.svg)](https://github.com/remarkablepc/Starlight-Notices/releases)
[![Sponsor @remarkablepc](https://img.shields.io/badge/Sponsor-GitHub%20Sponsors-ea4aaa?logo=githubsponsors)](https://github.com/sponsors/remarkablepc?utm_source=starlight-notices&utm_medium=readme&utm_campaign=sponsor)
[![Donate PayPal](https://img.shields.io/badge/Donate-PayPal%20%2F%20Venmo-00457C?logo=paypal)](https://www.paypal.com/ncp/payment/EKH76RTYHH24S?utm_source=starlight-notices&utm_medium=readme&utm_campaign=donate)

> **Download:** [starlight-notices.zip (v2.8.1)](https://github.com/remarkablepc/Starlight-Notices/releases/latest/download/starlight-notices.zip)  
> *Install using the `starlight-notices.zip` release asset rather than GitHub's "Code -> Download ZIP" button, which extracts into `Starlight-Notices-main` instead of `starlight-notices`.*

**Starlight Notices** (**Star** for 1-click `★` persistent priority notices + **Light** for its fast, zero-CPT footprint) is a lightweight multi-zone announcement bar & urgent notice plugin for WordPress.

## Key Features

- **Zero-CPT Lightweight Footprint:** Native WordPress admin UI (`wp-list-table`, `form-table`, standard controls) with no bloated frameworks.
- **Multi-Zone Placements:** Display notices in the **Top Bar** (with Divi fixed-header auto-offset), **Below Header**, **Fixed Bottom Bar**, **Corner Slide-Ins**, or inline via `[starlight_notice]`.
- **Live Countdown Timer:** Optional countdown display for deadlines, events, or limited announcements.
- **CTA Button Styles & Smart Links:** Clean banner and button links with customizable call-to-action styling.
- **1-Click ON/OFF & `★` Priority Star:** Quickly toggle notices active/inactive or mark urgent notices persistent so visitors don't miss them.

## Shortcode Usage

Place `[starlight_notice]` in any page, post, or widget area. Optional attributes:

| Attribute | Description |
| :--- | :--- |
| `id` | Render a specific notice by ID |
| `featured="true"` / `starred="true"` | Show only `★` starred/featured notices |

When called without `id` or `featured`/`starred`, `[starlight_notice]` displays active notices whose placement is set to **Shortcode**.

Example:

```text
[starlight_notice]
[starlight_notice starred="true"]
```

## Build & Packaging

Build a release zip in `dist/starlight-notices.zip` without bumping the version:

```powershell
powershell -NoProfile -File build.ps1 -NoBump
```

Build with a patch version bump:

```powershell
powershell -NoProfile -File build.ps1 -BumpPatch
```

## Installation

1. Download `starlight-notices.zip` from the latest [GitHub Release](https://github.com/remarkablepc/Starlight-Notices/releases/latest).
2. In WordPress, go to **Plugins → Add New → Upload Plugin**, upload the zip, and activate **Starlight Notices**.
3. Future updates are delivered directly inside WordPress via the built-in GitHub Releases updater.

## Support Development

If Starlight Notices saves you time, consider supporting ongoing maintenance:

- [Sponsor on GitHub](https://github.com/sponsors/remarkablepc?utm_source=starlight-notices&utm_medium=readme&utm_campaign=sponsor)
- [Donate via PayPal / Venmo](https://www.paypal.com/ncp/payment/EKH76RTYHH24S?utm_source=starlight-notices&utm_medium=readme&utm_campaign=donate)
