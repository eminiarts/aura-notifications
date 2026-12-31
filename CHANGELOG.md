# Changelog

All notable changes to `notifications` will be documented in this file.

## Unreleased

- The bell opens the panel again: the plugin sets `aura.components.notifications` (needs aura-cms with that key).
- Pages, cards, tabs and the panel follow Aura's design tokens (radius, padding, control height) and dark mode.
- Compatible with Laravel 13 and Livewire 4; `SystemUpdate::$globalSearch` no longer redeclares Aura's property type.
- A new system update is a draft (`is_published` false) until published.
