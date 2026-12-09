<?php

declare(strict_types=1);

/**
 * Copyright 2026 codaipro — Lucky Yaduvanshi (https://luckyyaduvanshi.in)
 * Original source: https://github.com/Luckyyaduvanshiofficial/php-s3
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */

namespace PhpS3\Admin;

use PhpS3\Http\Response;

/**
 * Server-rendered admin templates (no framework, no build step).
 *
 * Design system, "the operator's ledger": warm paper canvas, ink text,
 * one freight-stamp rust accent, hairline rules, 3px corners, no shadows.
 * Mono carries every technical value (names, keys, endpoints, counts);
 * sans carries prose. The same world as the project's documentation site,
 * translated to the product register: dense, precise, operational.
 */
final class Views
{
    private const CSS = <<<'CSS'
:root { color-scheme: light; }
html[data-theme="dark"] { color-scheme: dark; }
*, *::before, *::after { box-sizing: border-box; }

/* light tokens --------------------------------------------------------- */
:root {
  --canvas: oklch(0.966 0.007 85);
  --surface: oklch(0.988 0.004 85);
  --sunken: oklch(0.938 0.011 82);
  --ink: oklch(0.245 0.014 72);
  --text: oklch(0.34 0.013 74);
  --muted: oklch(0.475 0.012 75);
  --faint: oklch(0.52 0.011 78);
  --rule: oklch(0.855 0.011 80);
  --rule-strong: oklch(0.715 0.013 78);
  --stamp: oklch(0.545 0.152 42);
  --stamp-strong: oklch(0.475 0.14 40);
  --stamp-soft: oklch(0.935 0.03 55);
  --on-stamp: oklch(0.985 0.005 85);
  --ok: oklch(0.52 0.095 150);
  --ok-soft: oklch(0.945 0.026 152);
  --warn: oklch(0.62 0.115 75);
  --warn-soft: oklch(0.95 0.03 80);
  --danger: oklch(0.525 0.155 27);
  --danger-soft: oklch(0.945 0.028 30);
  --rail: var(--surface);
  --on-rail: var(--ink);
  --on-rail-muted: var(--muted);
  --sans: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
  --mono: ui-monospace, SFMono-Regular, Menlo, Consolas, "Liberation Mono", monospace;
  --radius: 3px;
}

/* dark tokens ---------------------------------------------------------- */
html[data-theme="dark"] {
    --canvas: oklch(0.205 0.012 70);
    --surface: oklch(0.248 0.012 70);
    --sunken: oklch(0.183 0.012 70);
    --ink: oklch(0.955 0.007 85);
    --text: oklch(0.878 0.01 80);
    --muted: oklch(0.705 0.011 78);
    --faint: oklch(0.64 0.011 78);
    --rule: oklch(0.315 0.012 72);
    --rule-strong: oklch(0.43 0.013 72);
    --stamp: oklch(0.72 0.128 55);
    --stamp-strong: oklch(0.815 0.105 58);
    --stamp-soft: oklch(0.305 0.05 45);
    --on-stamp: oklch(0.205 0.012 70);
    --ok: oklch(0.75 0.09 150);
    --ok-soft: oklch(0.3 0.04 152);
    --warn: oklch(0.8 0.1 80);
    --warn-soft: oklch(0.31 0.04 75);
    --danger: oklch(0.72 0.125 28);
    --danger-soft: oklch(0.31 0.05 28);
    --rail: oklch(0.183 0.012 70);
    --on-rail: oklch(0.955 0.007 85);
    --on-rail-muted: oklch(0.66 0.011 78);
}

/* base ----------------------------------------------------------------- */
html { -webkit-text-size-adjust: 100%; }
body { font: 15px/1.55 var(--sans); margin: 0; background: var(--canvas); color: var(--text); }
::selection { background: var(--stamp-soft); color: var(--ink); }
::placeholder { color: var(--faint); }
strong { color: var(--ink); }
a { color: var(--stamp-strong); text-underline-offset: 2px; }
a:hover { color: var(--stamp); }
:focus-visible { outline: 2px solid var(--stamp); outline-offset: 2px; }

.skip { position: absolute; left: -9999px; top: 0; z-index: 100; background: var(--ink); color: var(--canvas); padding: .5rem .9rem; font: 600 .85rem var(--sans); }
.skip:focus { left: .5rem; top: .5rem; }

/* app shell and collapsible sidebar ------------------------------------ */
.app-shell { min-width: 0; min-height: 100vh; display: grid; grid-template-columns: 256px minmax(0, 1fr); }
.rail { height: 100vh; position: sticky; top: 0; overflow: visible; z-index: 20; background: var(--rail); color: var(--on-rail); border-right: 1px solid var(--rule-strong); }
.rail-inner { height: 100%; display: flex; flex-direction: column; gap: 1.15rem; padding: 1rem .8rem .8rem; }
.brand-row { display: flex; align-items: center; justify-content: space-between; gap: .5rem; min-height: 40px; padding: 0 .3rem; }
.brand { display: inline-flex; align-items: center; gap: .62rem; min-width: 0; color: var(--on-rail); text-decoration: none; font: 700 .91rem var(--mono); letter-spacing: .01em; }
.brand-logo { width: 25px; height: 25px; display: grid; place-items: center; flex: 0 0 auto; color: var(--stamp-strong); }
.brand-logo svg { width: 25px; height: 25px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
.brand-name { overflow: hidden; white-space: nowrap; }
.sidebar-toggle { display: grid; place-items: center; width: 34px; height: 34px; flex: 0 0 auto; padding: 0; background: transparent; color: var(--on-rail-muted); border: 1px solid transparent; }
.sidebar-toggle:hover { color: var(--ink); background: var(--sunken); border-color: var(--rule); }
.sidebar-toggle svg { fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; transition: transform .16s ease; }
.sidebar-nav { flex: 1; min-height: 0; overflow-y: auto; display: flex; flex-direction: column; gap: 1.2rem; padding: .15rem .1rem; }
.nav-group { display: grid; gap: .2rem; }
.nav-heading { margin: 0 0 .35rem; padding: 0 .65rem; color: var(--faint); font: 600 .64rem var(--mono); letter-spacing: .12em; text-transform: uppercase; }
.nav-link { min-height: 40px; display: flex; align-items: center; gap: .75rem; padding: .52rem .65rem; border: 1px solid transparent; border-radius: var(--radius); color: var(--on-rail-muted); text-decoration: none; font-size: .87rem; white-space: nowrap; }
.nav-link:hover { color: var(--ink); background: var(--sunken); }
.nav-link[aria-current="page"] { color: var(--ink); background: var(--stamp-soft); border-color: color-mix(in oklch, var(--stamp) 34%, transparent); font-weight: 600; }
.nav-icon { display: grid; place-items: center; width: 20px; height: 20px; flex: 0 0 auto; }
.nav-icon svg { width: 18px; height: 18px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
.nav-label { overflow: hidden; text-overflow: ellipsis; }
.sidebar-profile { position: relative; border-top: 1px solid var(--rule); padding-top: .7rem; }
.profile-menu { position: relative; }
.profile-trigger { display: flex; align-items: center; gap: .7rem; width: 100%; padding: .45rem .5rem; border-radius: var(--radius); color: var(--on-rail); cursor: pointer; list-style: none; }
.profile-trigger::-webkit-details-marker { display: none; }
.profile-trigger:hover, .profile-menu[open] .profile-trigger { background: var(--sunken); }
.avatar { display: grid; place-items: center; width: 34px; height: 34px; flex: 0 0 auto; border-radius: 50%; background: var(--stamp-soft); color: var(--stamp-strong); font: 700 .82rem var(--mono); }
.profile-copy { min-width: 0; flex: 1; display: grid; }
.profile-copy strong { overflow: hidden; color: var(--on-rail); font-size: .83rem; text-overflow: ellipsis; white-space: nowrap; }
.profile-copy span { color: var(--on-rail-muted); font-size: .73rem; }
.profile-chevron { color: var(--on-rail-muted); font-size: 1.1rem; line-height: 1; }
.profile-popover { display: none; position: absolute; z-index: 30; left: 100%; bottom: 0; width: 230px; padding: .85rem; background: var(--surface); border: 1px solid var(--rule-strong); border-radius: var(--radius); box-shadow: 0 10px 28px oklch(0 0 0 / .16); color: var(--text); }
.profile-menu:hover .profile-popover, .profile-menu:focus-within .profile-popover, .profile-menu[open] .profile-popover { display: grid; gap: .75rem; }
.profile-identity { display: grid; gap: .1rem; padding-bottom: .65rem; border-bottom: 1px solid var(--rule); }
.profile-identity strong { color: var(--ink); font-size: .9rem; }
.profile-identity span { color: var(--muted); font-size: .78rem; }
.appearance-control { display: grid; gap: .4rem; margin: 0; color: var(--muted); font: 600 .67rem var(--mono); text-transform: uppercase; letter-spacing: .08em; }
.appearance-label { display: inline-flex; align-items: center; gap: .42rem; }
.appearance-label svg { width: 14px; height: 14px; fill: none; stroke: currentColor; stroke-width: 1.7; stroke-linecap: round; stroke-linejoin: round; }
.appearance-control select { width: 100%; margin: 0; padding: .5rem .7rem; border-color: var(--rule-strong); border-radius: 7px; background: var(--surface); color: var(--ink); font: 500 .84rem var(--sans); text-transform: none; letter-spacing: 0; cursor: pointer; }
.profile-signout { margin: 0; }
.profile-signout .ghost { width: 100%; text-align: left; background: transparent; color: var(--danger); border: 1px solid var(--rule); border-radius: var(--radius); font: 600 .84rem var(--sans); padding: .48rem .6rem; cursor: pointer; }
.profile-signout .ghost:hover { background: var(--danger-soft); border-color: var(--danger); }
.public-header { min-height: 58px; display: flex; align-items: center; justify-content: space-between; gap: 1rem; padding: .7rem 1.5rem; background: var(--rail); border-bottom: 1px solid var(--rule-strong); }
.public-header .brand { color: var(--on-rail); }
.public-header .appearance-control { display: flex; align-items: center; }
.public-header .appearance-control select { width: auto; min-width: 7rem; }
.app-content { min-width: 0; }
main { width: 100%; min-width: 0; max-width: none; margin: 1.7rem 0 3rem; padding: 0 clamp(1rem, 2vw, 2rem); }
main:focus { outline: none; }
.auth-split { min-height: 100vh; display: grid; grid-template-columns: minmax(360px, .88fr) minmax(480px, 1.12fr); background: var(--surface); }
.auth-form-side { min-width: 0; display: grid; place-items: center; padding: clamp(1.5rem, 5vw, 4.5rem); }
.auth-form-wrap { width: min(100%, 430px); }
.auth-install-wrap { width: min(100%, 720px); }
.auth-brand { display: inline-flex; align-items: center; gap: .7rem; color: var(--ink); text-decoration: none; font: 650 .95rem var(--sans); margin-bottom: clamp(1.75rem, 3vh, 2.5rem); }
.auth-brand .brand-logo { width: 30px; height: 30px; display: grid; place-items: center; color: var(--stamp-strong); }
.auth-brand .brand-logo svg { width: 27px; height: 27px; fill: none; stroke: currentColor; stroke-width: 1.65; stroke-linecap: round; stroke-linejoin: round; }
.auth-form-card h1 { margin-bottom: .45rem; font-size: 1.85rem; letter-spacing: -.035em; }
.auth-form-card > p { margin: 0 0 1.2rem; color: var(--muted); font-size: .92rem; }
.auth-form-card form { display: grid; }
.auth-form-card input { margin-bottom: .8rem; }
.auth-form-card button { width: 100%; margin-top: .1rem; }
.auth-form-card .auth-error { margin: 0 0 1rem; }
.install-intro { max-width: 62ch; }
.install-check { display: flex; align-items: center; gap: .45rem; margin: 0 0 .85rem; padding: 0; color: var(--ink); font-size: .8rem; }
.install-check::before { content: ""; width: .48rem; height: .48rem; flex: 0 0 auto; border-radius: 50%; background: var(--ok); }
.install-check strong { font-weight: 650; }
.install-check span { color: var(--muted); }
.install-sections { display: grid; grid-template-columns: minmax(0, 1fr); gap: 0; margin: .9rem 0; }
.install-section { min-width: 0; padding: .9rem 0 .15rem; border-top: 1px solid var(--rule); }
.install-section:first-child { padding-top: .15rem; border-top: 0; }
.install-section-heading { display: flex; align-items: flex-start; gap: .65rem; margin-bottom: .7rem; }
.install-step { width: 1.65rem; height: 1.65rem; flex: 0 0 auto; display: grid; place-items: center; border-radius: 50%; background: var(--stamp-soft); color: var(--stamp-strong); font: 600 .69rem var(--mono); }
.install-section-heading h2 { margin: .05rem 0 .12rem; color: var(--ink); font: 650 .92rem var(--sans); letter-spacing: -.015em; text-transform: none; }
.install-section-description { margin: 0; color: var(--muted); font-size: .79rem; }
.install-field-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 0 .7rem; }
.install-field { min-width: 0; }
.install-field-full { grid-column: 1 / -1; }
.install-field input { margin-bottom: .65rem; padding: .55rem .65rem; }
.auth-form-card .install-submit { width: auto; min-width: 190px; justify-self: start; padding: .62rem 1rem; }
.auth-install-side { align-items: start; padding-block: clamp(2rem, 4vh, 3rem); }
.auth-secondary { margin: 1.4rem 0 0; color: var(--muted); font-size: .86rem; text-align: center; }
.auth-visual { min-height: 100vh; position: relative; display: flex; align-items: flex-end; overflow: hidden; padding: clamp(2rem, 5vw, 5.5rem); background: #211e1b url('/_admin/assets/signin-data-center.jpg') center / cover no-repeat; }
.auth-visual::after { content: ""; position: absolute; inset: 0; background: linear-gradient(180deg, oklch(0.12 0.01 60 / .18) 10%, oklch(0.12 0.01 60 / .18) 42%, oklch(0.12 0.01 60 / .88) 100%); }
.auth-copy { position: relative; z-index: 1; max-width: 570px; color: white; }
.auth-copy h2 { margin: 0 0 .75rem; color: white; font: 600 clamp(2rem, 3.5vw, 3.25rem)/1.08 var(--sans); letter-spacing: -.045em; text-transform: none; }
.auth-copy p { max-width: 470px; margin: 0; color: oklch(.94 .01 80 / .84); font-size: 1rem; line-height: 1.7; }
.photo-credit { position: absolute; z-index: 1; right: 1.5rem; bottom: 1.2rem; color: oklch(.94 .01 80 / .72); font-size: .72rem; text-decoration: none; }
.photo-credit:hover { color: white; text-decoration: underline; }
.auth-theme { position: absolute; z-index: 2; top: 1.25rem; right: 1.25rem; }
.auth-theme .appearance-control { display: flex; align-items: center; gap: .75rem; padding: .48rem .55rem .48rem .8rem; color: white; background: oklch(.12 .01 60 / .68); border: 1px solid oklch(.96 .01 80 / .25); border-radius: 999px; backdrop-filter: blur(12px); }
.auth-theme .appearance-label { white-space: nowrap; }
.auth-theme .appearance-control select { width: auto; min-width: 7.5rem; padding: .4rem 1.9rem .4rem .7rem; border-color: oklch(.96 .01 80 / .25); border-radius: 999px; background-color: oklch(.96 .01 80 / .12); color: white; }
.auth-theme .appearance-control select option { color: var(--ink); background: var(--surface); }
h1 { font-size: 1.22rem; font-weight: 650; color: var(--ink); margin: 0 0 .4rem; letter-spacing: -0.01em; }
h2 { font: 600 .72rem var(--mono); text-transform: uppercase; letter-spacing: .1em; color: var(--faint); margin: 0 0 .9rem; }
.hint { font-size: .82rem; color: var(--muted); margin: .55rem 0 0; }
.muted { color: var(--muted); font-size: .86rem; }
.mono { font-family: var(--mono); }

/* dashboard ------------------------------------------------------------ */
.page-head { display: flex; align-items: center; justify-content: space-between; gap: 1.25rem; margin-bottom: 1.6rem; }
.page-head h1 { font-size: clamp(1.65rem, 2.5vw, 2.15rem); letter-spacing: -.035em; }
.page-head .muted { margin: .4rem 0 0; }
.page-actions { display: flex; gap: .55rem; flex-wrap: wrap; }
.metric-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: .9rem; margin-bottom: 1.25rem; }
.metric-grid-three { grid-template-columns: repeat(3, minmax(0, 1fr)); }
.metric-card { min-height: 132px; background: var(--surface); border: 1px solid var(--rule); border-radius: var(--radius); padding: 1.1rem 1.2rem; }
.metric-grid-three .metric-card { min-height: 116px; padding: 1rem 1.1rem; }
.metric-grid-three .metric-value { margin-top: .45rem; font-size: 1.45rem; font-weight: 550; letter-spacing: -.025em; }
.metric-label { display: block; color: var(--muted); font-size: .84rem; }
.metric-value { display: block; margin-top: .65rem; color: var(--ink); font: 600 clamp(1.5rem, 2.5vw, 2rem)/1.1 var(--mono); font-variant-numeric: tabular-nums; letter-spacing: -.04em; }
.metric-note { display: block; margin-top: .45rem; color: var(--faint); font-size: .78rem; }
.metric-card > .bar { margin-top: .75rem; }
.overview-grid { display: grid; grid-template-columns: minmax(0, 1.65fr) minmax(270px, .85fr); gap: 1rem; align-items: start; }
.overview-grid .panel { margin-bottom: 1rem; }
.section-head { display: flex; align-items: baseline; justify-content: space-between; gap: .75rem; margin-bottom: .85rem; }
.section-head h2 { margin: 0; color: var(--ink); font: 600 1rem/1.3 var(--sans); letter-spacing: -.015em; text-transform: none; }
.section-head a { display: inline-flex; align-items: center; gap: .35rem; color: var(--stamp-strong); font-size: .82rem; font-weight: 550; text-decoration: none; white-space: nowrap; }
.section-head a:hover { color: var(--ink); text-decoration: underline; text-underline-offset: 3px; }
.bucket-name { color: var(--ink); font: 550 .9rem var(--sans); }
.bucket-name a { color: inherit; text-decoration: none; }
.bucket-name a:hover { color: var(--stamp-strong); text-decoration: underline; text-underline-offset: 3px; }
.system-list { display: grid; gap: .65rem; margin: 0; }
.system-list > div { display: flex; justify-content: space-between; gap: 1rem; padding-bottom: .55rem; border-bottom: 1px solid var(--rule); }
.system-list > div:last-child { border-bottom: 0; padding-bottom: 0; }
.system-list dt { color: var(--muted); font-size: .84rem; }
.system-list dd { margin: 0; color: var(--ink); font: 500 .82rem var(--mono); text-align: right; }
.status-banner { margin-bottom: 1.15rem; }

/* panels --------------------------------------------------------------- */
.panel { background: var(--surface); border: 1px solid var(--rule); border-radius: var(--radius); padding: 1.15rem 1.25rem; margin-bottom: 1.6rem; }
.panel.narrow { max-width: 400px; margin: 15vh auto 2rem; }
.command { border-color: var(--rule-strong); }
.command-head { display: flex; align-items: baseline; justify-content: space-between; gap: .5rem 1.25rem; flex-wrap: wrap; margin-bottom: .9rem; }
.command-head h2 { margin: 0; }
.command-head .hint { margin: 0; }

/* forms ---------------------------------------------------------------- */
label { display: block; font: 600 .72rem var(--mono); text-transform: uppercase; letter-spacing: .08em; color: var(--muted); margin: 0 0 .3rem; }
input, select { width: 100%; padding: .5rem .6rem; margin: 0 0 .9rem; border: 1px solid var(--rule-strong); border-radius: var(--radius); background: var(--surface); color: var(--ink); font: inherit; transition: border-color .12s ease-out, box-shadow .12s ease-out; }
input:hover, select:hover { border-color: var(--faint); }
input:focus, select:focus { outline: none; border-color: var(--stamp); box-shadow: 0 0 0 2px var(--stamp-soft); }
input[readonly] { background: var(--sunken); }
input.mono { font-family: var(--mono); }
.inline { display: flex; gap: .8rem; align-items: start; }
.inline > div { flex: 1; min-width: 0; }
.row { display: flex; gap: .6rem; align-items: center; margin-bottom: .9rem; }
.row input, .row select { flex: 1; margin: 0; }
.row button { flex: 0 0 auto; }
.command-form { display: flex; gap: .6rem; align-items: end; }
.command-form input { flex: 1; margin: 0; }
.command-form .btn { flex: 0 0 auto; }
fieldset { border: 0; padding: 0; margin: 0 0 1.1rem; }
legend { font: 600 .72rem var(--mono); text-transform: uppercase; letter-spacing: .1em; color: var(--faint); margin-bottom: .7rem; padding: 0; }

/* buttons --------------------------------------------------------------- */
button, .btn { display: inline-block; background: var(--stamp); color: var(--on-stamp); border: 1px solid var(--stamp); border-radius: var(--radius); padding: .5rem .95rem; font: 600 .88rem var(--sans); text-decoration: none; cursor: pointer; transition: background .12s ease-out, border-color .12s ease-out, transform .06s ease-out; }
button:hover, .btn:hover { background: var(--stamp-strong); border-color: var(--stamp-strong); color: var(--on-stamp); }
button:active, .btn:active { transform: translateY(1px); }
button.secondary, .btn.secondary { background: transparent; color: var(--ink); border-color: var(--rule-strong); }
button.secondary:hover, .btn.secondary:hover { background: var(--sunken); border-color: var(--faint); }
button.danger, .btn.danger { background: transparent; color: var(--danger); border-color: var(--danger); }
button.danger:hover, .btn.danger:hover { background: var(--danger-soft); color: var(--danger); }
button:disabled { opacity: .55; cursor: not-allowed; transform: none; }
button.small { padding: .32rem .6rem; font-size: .8rem; }
button.copy { font-family: var(--mono); font-size: .78rem; min-width: 76px; }

/* tables ---------------------------------------------------------------- */
.table-scroll { overflow-x: auto; }
dialog.app-dialog { width: min(100% - 2rem, 520px); max-width: 520px; max-height: min(90vh, 760px); padding: 0; overflow: auto; color: var(--text); background: var(--surface); border: 1px solid var(--rule-strong); border-radius: 8px; box-shadow: 0 24px 80px oklch(0 0 0 / .28); }
dialog.app-dialog::backdrop { background: oklch(0.12 0.01 60 / .58); backdrop-filter: blur(2px); }
.dialog-content { padding: 1.35rem; }
.dialog-head { display: flex; justify-content: space-between; align-items: flex-start; gap: 1rem; margin-bottom: 1.1rem; }
.dialog-head h2 { margin: 0; color: var(--ink); font-size: 1.2rem; letter-spacing: -.02em; text-transform: none; }
.dialog-head p { margin: .35rem 0 0; color: var(--muted); font-size: .87rem; }
.dialog-close { width: 2rem; min-width: 2rem; height: 2rem; padding: 0; display: grid; place-items: center; color: var(--muted); background: transparent; border-color: var(--rule); font-size: 1.2rem; }
.dialog-close:hover { color: var(--ink); background: var(--sunken); }
.dialog-form { display: grid; gap: .15rem; }
.dialog-actions { display: flex; justify-content: flex-end; gap: .55rem; margin-top: 1.2rem; }
.icon-action { width: 2.15rem; height: 2.15rem; display: inline-grid; place-items: center; padding: 0; color: var(--muted); background: transparent; border-color: var(--rule); }
.icon-action:hover { color: var(--ink); background: var(--sunken); }
.icon-action.danger { color: var(--danger); }
.icon-action svg { width: 16px; height: 16px; fill: none; stroke: currentColor; stroke-width: 1.8; stroke-linecap: round; stroke-linejoin: round; }
.table-actions { display: flex; justify-content: flex-end; gap: .35rem; }
.users-toolbar { display: flex; align-items: center; gap: .6rem; margin-bottom: 1rem; }
.users-toolbar input { flex: 1; margin: 0; }
.table-toolbar { display: flex; align-items: center; gap: .6rem; margin: 0 0 .75rem; }
.table-toolbar input { flex: 1; min-width: 0; margin: 0; }
.objects-toolbar { display: flex; align-items: center; gap: .65rem; margin-bottom: .75rem; }
.objects-toolbar input[type="search"] { flex: 1; min-width: 0; margin: 0; }
.objects-toolbar select { width: auto; min-width: 150px; margin: 0; }
.object-table td { padding-top: .38rem; padding-bottom: .38rem; }
.object-table .object-name { width: 55%; }
.object-actions { display: flex; justify-content: flex-end; gap: .3rem; }
.object-actions form { display: flex; margin: 0; }
.file-breadcrumbs { margin: -.55rem 0 1rem; color: var(--muted); font-size: .85rem; }
.file-breadcrumbs a { text-decoration: none; }
table { width: 100%; border-collapse: collapse; }
th { font: 600 .68rem var(--mono); text-transform: uppercase; letter-spacing: .09em; color: var(--faint); text-align: left; padding: 0 .5rem .5rem; border-bottom: 1px solid var(--rule-strong); }
td { padding: .55rem .5rem; border-bottom: 1px solid var(--rule); font-size: .92rem; vertical-align: middle; }
tbody tr:last-child td { border-bottom: 0; }
tbody tr:hover { background: var(--sunken); }
td.num, th.num { text-align: right; font-variant-numeric: tabular-nums; }
td.num { font-family: var(--mono); font-size: .86rem; }
td.mono { font-family: var(--mono); font-size: .86rem; }
td.actions { text-align: right; white-space: nowrap; }
td.actions form { display: inline; }
td.actions form + form { margin-left: .4rem; }
.empty { color: var(--faint); font-family: var(--mono); font-size: .85rem; padding: .9rem .25rem; }

/* status ---------------------------------------------------------------- */
.status { display: inline-flex; align-items: center; gap: .4rem; font-size: .85rem; }
.status::before { content: ""; width: 7px; height: 7px; border-radius: 50%; background: var(--faint); flex: 0 0 auto; }
.status.on { color: var(--ok); }
.status.on::before { background: var(--ok); }
.status.bad { color: var(--danger); }
.status.bad::before { background: var(--danger); }

/* notices ---------------------------------------------------------------- */
.flash, .err, .notice-warn { border-radius: var(--radius); padding: .65rem .85rem; margin-bottom: 1.1rem; font-size: .9rem; }
.flash { background: var(--stamp-soft); border: 1px solid var(--stamp); border-left-width: 3px; color: var(--ink); word-break: break-all; }
.err { background: var(--danger-soft); border: 1px solid var(--danger); border-left-width: 3px; color: var(--ink); }
.err ul { margin: .25rem 0 0; padding-left: 1.1rem; }
.notice-warn { background: var(--warn-soft); border: 1px solid var(--warn); border-left-width: 3px; color: var(--ink); }

/* code -------------------------------------------------------------------- */
code { font-family: var(--mono); font-size: .86em; background: var(--sunken); padding: .12rem .35rem; border-radius: 2px; word-break: break-all; }
pre { min-width: 0; max-width: 100%; font-family: var(--mono); font-size: .82rem; line-height: 1.65; background: var(--sunken); border: 1px solid var(--rule); border-radius: var(--radius); padding: .85rem .95rem; overflow-x: auto; white-space: pre-wrap; overflow-wrap: anywhere; margin: 0; color: var(--ink); }
.code-block { position: relative; }
.code-block pre { padding-right: 6.5rem; }
.code-block .copy-anchor { position: absolute; top: .5rem; right: .5rem; }
.connect-intro { max-width: 74ch; margin: 0 0 1rem; }
.connect-panel { min-width: 0; margin-bottom: 1rem; }
.connect-panel h2 { margin-bottom: .8rem; }
.connect-fields { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: .25rem 1rem; }
.connect-field { min-width: 0; }
.connect-field-wide { grid-column: span 2; }
.connect-field-full { grid-column: 1 / -1; }
.connect-field .row { margin-bottom: .5rem; }
.connect-field label { margin-top: .2rem; }
.connect-credential { display: grid; gap: .65rem; }
.connect-credential .row { margin-bottom: 0; }
.connect-examples { display: grid; min-width: 0; gap: .65rem; }
.connect-examples details { min-width: 0; border: 1px solid var(--rule); border-radius: var(--radius); background: var(--surface); }
.connect-examples summary { padding: .75rem .9rem; color: var(--ink); cursor: pointer; font-weight: 600; }
.connect-examples details[open] summary { border-bottom: 1px solid var(--rule); }
.connect-examples pre { margin: .75rem; }
.connect-examples .code-block { margin: .75rem; }
.connect-examples .code-block pre { margin: 0; }

/* spec sheet --------------------------------------------------------------- */
.spec { display: grid; grid-template-columns: repeat(auto-fill, minmax(230px, 1fr)); gap: .5rem 1.5rem; margin: 0 0 1rem; }
.spec > div { display: flex; justify-content: space-between; align-items: baseline; gap: 1rem; border-bottom: 1px solid var(--rule); padding: .35rem 0; }
.spec dt { font: 500 .78rem var(--mono); color: var(--faint); }
.spec dd { margin: 0; font: 500 .82rem var(--mono); color: var(--ink); font-variant-numeric: tabular-nums; }

/* usage bar ---------------------------------------------------------------- */
.bar { height: 8px; background: var(--sunken); border: 1px solid var(--rule); border-radius: var(--radius); overflow: hidden; margin: .55rem 0 .2rem; }
.bar > span { display: block; height: 100%; background: var(--ok); }
.bar.warn > span { background: var(--warn); }
.bar.danger > span { background: var(--danger); }

/* onboarding steps ----------------------------------------------------------- */
.steps { margin: 0; padding-left: 1.3rem; display: grid; gap: .85rem; }
.steps li strong { color: var(--ink); }
.steps .muted { display: block; font-size: .84rem; margin-top: .1rem; }

/* upload dropzone ------------------------------------------------------------- */
.dropzone { border: 1px dashed var(--rule-strong); border-radius: var(--radius); background: var(--surface); color: var(--muted); text-align: center; padding: 1.1rem; margin-top: .9rem; }
.dropzone.drag { border-color: var(--stamp); background: var(--stamp-soft); color: var(--ink); }
progress { width: 100%; margin-top: .6rem; }

/* responsive ---------------------------------------------------------------- */
@media (max-width: 960px) {
  .metric-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 640px) {
  .app-shell { grid-template-columns: 68px minmax(0, 1fr); }
  html[data-sidebar="expanded"] .rail { position: fixed; inset: 0 auto 0 0; width: 256px; box-shadow: 0 10px 30px oklch(0 0 0 / .18); }
  .rail { width: 68px; }
  .rail-inner { width: 100%; }
  html:not([data-sidebar="expanded"]) .rail-inner { padding-inline: .42rem; }
  html:not([data-sidebar="expanded"]) .brand-name,
  html:not([data-sidebar="expanded"]) .nav-heading,
  html:not([data-sidebar="expanded"]) .nav-label,
  html:not([data-sidebar="expanded"]) .profile-copy,
  html:not([data-sidebar="expanded"]) .profile-chevron { display: none; }
  html:not([data-sidebar="expanded"]) .brand-row { justify-content: center; padding: 0; }
  html:not([data-sidebar="expanded"]) .brand { display: none; }
  html:not([data-sidebar="expanded"]) .sidebar-toggle { margin: 0 auto; }
  html:not([data-sidebar="expanded"]) .nav-link,
  html:not([data-sidebar="expanded"]) .profile-trigger { justify-content: center; padding-inline: .4rem; }
  .profile-popover { left: 100%; }
  main { margin-top: 1.5rem; padding: 0 .85rem; }
  .public-header { padding-inline: .9rem; }
  .auth-split { grid-template-columns: minmax(0, 1fr); }
  .auth-form-side { min-height: 100vh; padding: 1.5rem; }
  .auth-visual { display: none; }
  .auth-brand { margin-bottom: 2rem; }
  .page-head { align-items: flex-start; flex-direction: column; }
  .page-actions { width: 100%; }
  .users-toolbar { align-items: stretch; flex-direction: column; }
  .users-toolbar .btn { width: 100%; }
  .objects-toolbar { align-items: stretch; }
  .objects-toolbar select { min-width: 120px; }
  .dialog-content { padding: 1rem; }
  .metric-grid { gap: .6rem; }
  .metric-grid-three { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  .metric-card { min-height: 112px; padding: .9rem; }
  .metric-value { font-size: 1.4rem; }
  .overview-grid { grid-template-columns: minmax(0, 1fr); }
  .panel { padding: 1rem; }
  .command-form { flex-direction: column; align-items: stretch; }
  .command-form .btn { width: 100%; }
  .inline { flex-direction: column; gap: 0; }
  .row { flex-wrap: wrap; }
  .row input, .row select { flex: 1 1 180px; }
  input, select, button { font-size: 16px; }
}
@media (max-width: 800px) {
  .install-sections { grid-template-columns: minmax(0, 1fr); }
  .auth-install-wrap { width: min(100%, 620px); }
  .connect-fields { grid-template-columns: minmax(0, 1fr); }
  .connect-field-wide { grid-column: auto; }
  .auth-split { grid-template-columns: minmax(0, 1fr); }
  .auth-visual { display: none; }
  .auth-theme { top: 1rem; right: 1rem; }
  .auth-theme .appearance-control { color: var(--muted); background: var(--surface); border-color: var(--rule); box-shadow: 0 3px 14px oklch(0 0 0 / .08); }
  .auth-theme .appearance-control select { color: var(--ink); background-color: var(--surface); border-color: var(--rule-strong); }
}
html[data-sidebar="collapsed"] .app-shell { grid-template-columns: 72px minmax(0, 1fr); }
html[data-sidebar="collapsed"] .brand-name,
html[data-sidebar="collapsed"] .nav-heading,
html[data-sidebar="collapsed"] .nav-label,
html[data-sidebar="collapsed"] .profile-copy,
html[data-sidebar="collapsed"] .profile-chevron { display: none; }
html[data-sidebar="collapsed"] .rail-inner { padding-inline: .45rem; }
html[data-sidebar="collapsed"] .brand-row { justify-content: center; padding: 0; }
html[data-sidebar="collapsed"] .brand { display: none; }
html[data-sidebar="collapsed"] .sidebar-toggle { margin: 0 auto; }
html[data-sidebar="collapsed"] .sidebar-toggle svg { transform: rotate(180deg); }
html[data-sidebar="collapsed"] .nav-link,
html[data-sidebar="collapsed"] .profile-trigger { justify-content: center; padding-inline: .4rem; }
html[data-sidebar="collapsed"] .profile-popover { left: 100%; }
@media (max-width: 640px) {
  html[data-sidebar="collapsed"] .app-shell { grid-template-columns: 68px minmax(0, 1fr); }
  html[data-sidebar="expanded"] .app-shell { grid-template-columns: 68px minmax(0, 1fr); }
}
@media (prefers-reduced-motion: reduce) {
  * { transition: none !important; }
}
CSS;

    public static function login(?string $error, bool $registrationEnabled = false): Response
    {
        $csrf = self::sessionCsrf();
        $html = self::layout('Sign in | S3 Server', '
        <section class="auth-form-side"><div class="auth-form-wrap">
            <a class="auth-brand" href="/"><span class="brand-logo" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/><path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12.1V21M8 5.3l8 4.5"/></svg></span>Administration</a>
            <div class="auth-form-card"><h1>Sign in</h1>
            <p>Sign in to manage your storage, buckets, and access keys.</p>
            ' . ($error ? '<div class="err auth-error">' . self::e($error) . '</div>' : '') . '
            <form method="post" action="/_admin/login">
                <input type="hidden" name="_csrf" value="' . self::e($csrf) . '">
                <label for="f-username">Username</label>
                <input id="f-username" name="username" autofocus autocomplete="username" required>
                <label for="f-password">Password</label>
                <input id="f-password" name="password" type="password" autocomplete="current-password" required>
                <button type="submit">Sign in</button>
            </form>
            ' . ($registrationEnabled ? '<p class="auth-secondary">Need access? <a href="/_admin/register">Request an account</a></p>' : '') . '
            </div></div></section>
        <section class="auth-visual" aria-label="Private object storage">
            <div class="auth-copy"><h2>Your storage.<br>Your rules.</h2><p>Keep files, buckets, and access keys under your control with self-hosted S3-compatible storage.</p></div>
            <a class="photo-credit" href="https://unsplash.com/photos/2JJ3wBHu4_0" target="_blank" rel="noreferrer">Photo by Kevin Ache on Unsplash</a>
        </section>', false, true);

        return Response::html(200, $html);
    }

    public static function register(?string $error, string $csrf, array $values = []): Response
    {
        $body = '<div class="panel narrow"><h1>Request an account</h1><p class="muted">An administrator must review and activate the account and assign its storage quota.</p>'
            . ($error === null ? '' : '<div class="err">' . self::e($error) . '</div>')
            . '<form method="post" action="/_admin/register"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><label>Username</label><input name="username" autocomplete="username" required value="' . self::e((string) ($values['username'] ?? '')) . '"><label>Email</label><input type="email" name="email" autocomplete="email" required><label>Password (10 characters minimum)</label><input type="password" name="password" minlength="10" autocomplete="new-password" required><label>Confirm password</label><input type="password" name="confirm_password" minlength="10" autocomplete="new-password" required><button>Submit account request</button></form></div>';
        return Response::html(200, self::layout('Request an account | S3 Server', $body, false), ['Cache-Control' => 'no-store']);
    }

    public static function registerSubmitted(): Response
    {
        return Response::html(200, self::layout('Request received | S3 Server', '<div class="panel narrow"><h1>Request received</h1><p class="muted">Your account is pending administrator review. The administrator must activate it and assign a storage quota before you can sign in.</p></div>', false), ['Cache-Control' => 'no-store']);
    }

    /** @param array<string, array{ok: bool, detail: string}> $checks */
    public static function install(array $checks, ?array $errors, array $values = []): Response
    {
        $csrf = self::sessionCsrf();
        $errorHtml = $errors ? '<div class="err"><ul><li>' .
            implode('</li><li>', array_map(self::e(...), $errors)) . '</li></ul></div>' : '';
        $requirements = ['php', 'ext-pdo_mysql', 'ext-openssl', 'ext-fileinfo', 'ext-mbstring', 'data_root_writable'];
        $failed = [];
        foreach ($requirements as $name) {
            if (isset($checks[$name]) && !$checks[$name]['ok']) {
                $failed[] = self::e($checks[$name]['detail']);
            }
        }
        $requirementsHtml = $failed === []
            ? '<div class="install-check"><strong>Server checks passed</strong><span>PHP, required extensions, and the storage location are ready.</span></div>'
            : '<div class="notice-warn"><strong>Host setup needed:</strong> ' . implode(' · ', $failed) . '</div>';

        $html = self::layout('Install | S3 Server', '
        <section class="auth-form-side auth-install-side"><div class="auth-form-wrap auth-install-wrap">
            <a class="auth-brand" href="/"><span class="brand-logo" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/><path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12.1V21M8 5.3l8 4.5"/></svg></span>Administration</a>
            <div class="auth-form-card">
                <h1>Set up your storage</h1>
                <p class="install-intro">Connect a MySQL database and create the administrator account for this instance. Configuration and stored files stay outside the public folder.</p>
                ' . $errorHtml . $requirementsHtml . '
                <form method="post" action="/install" class="install-form">
                <input type="hidden" name="_csrf" value="' . self::e($csrf) . '">
                <div class="install-sections">
                    <section class="install-section" aria-labelledby="install-database-title">
                        <div class="install-section-heading"><span class="install-step" aria-hidden="true">01</span><div><h2 id="install-database-title">Database connection</h2><p class="install-section-description">Connect the MySQL database that will hold account and object metadata.</p></div></div>
                        <div class="install-field-grid">
                            <div class="install-field"><label for="f-db-name">Database name</label><input id="f-db-name" name="db_name" class="mono" value="' . self::e((string) ($values['db_name'] ?? '')) . '" autocomplete="off" required></div>
                            <div class="install-field"><label for="f-db-host">Host</label><input id="f-db-host" name="db_host" class="mono" value="' . self::e((string) ($values['db_host'] ?? '127.0.0.1')) . '" autocomplete="off" required></div>
                            <div class="install-field"><label for="f-db-user">Username</label><input id="f-db-user" name="db_username" class="mono" value="' . self::e((string) ($values['db_username'] ?? '')) . '" autocomplete="username" required></div>
                            <div class="install-field"><label for="f-db-port">Port</label><input id="f-db-port" name="db_port" type="number" min="1" max="65535" value="' . self::e((string) ($values['db_port'] ?? '3306')) . '" required></div>
                            <div class="install-field install-field-full"><label for="f-db-pass">Password</label><input id="f-db-pass" name="db_password" type="password" autocomplete="current-password" required></div>
                        </div>
                    </section>
                    <section class="install-section" aria-labelledby="install-admin-title">
                        <div class="install-section-heading"><span class="install-step" aria-hidden="true">02</span><div><h2 id="install-admin-title">Administrator account</h2><p class="install-section-description">Create the account you will use to manage this instance.</p></div></div>
                        <div class="install-field-grid">
                            <div class="install-field"><label for="f-admin-user">Username</label><input id="f-admin-user" name="admin_username" value="' . self::e((string) ($values['admin_username'] ?? '')) . '" autocomplete="username" required></div>
                            <div class="install-field"><label for="f-admin-pass">Password</label><input id="f-admin-pass" name="admin_password" type="password" minlength="10" autocomplete="new-password" required><p class="hint">Use at least 10 characters.</p></div>
                        </div>
                    </section>
                </div>
                <button class="install-submit" type="submit">Install S3 Server</button>
                </form>
            </div>
        </div></section>
        <section class="auth-visual" aria-label="Private object storage">
            <div class="auth-copy"><h2>Your storage.<br>Your rules.</h2><p>Set up a private S3-compatible storage service you control.</p></div>
            <a class="photo-credit" href="https://unsplash.com/photos/2JJ3wBHu4_0" target="_blank" rel="noreferrer">Photo by Kevin Ache on Unsplash</a>
        </section>', false, true);

        return Response::html(200, $html);
    }

    /**
     * @param array{id: int, username: string} $user
     * @param list<array<string, mixed>> $buckets
     * @param array<string, mixed> $info
     */
    public static function dashboard(array $user, array $buckets, array $info): Response
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);

        $rows = '';
        foreach (array_slice($buckets, 0, 8) as $bucket) {
            $bucketName = (string) $bucket['name'];
            $ownsBucket = isset($bucket['owner_id'], $user['id']) && (int) $bucket['owner_id'] === (int) $user['id'];
            $nameCell = $ownsBucket
                ? '<a href="' . self::e(self::bucketPath('/_admin/bucket', $bucketName)) . '">' . self::e($bucketName) . '</a>'
                : self::e($bucketName);
            $rows .= '<tr><td class="bucket-name">' . $nameCell . '</td>'
                . '<td>' . self::e((string) ($bucket['username'] ?? 'Unknown')) . '</td>'
                . '<td class="num">' . (int) $bucket['objects'] . '</td>'
                . '<td class="num">' . self::humanBytes((int) $bucket['bytes']) . '</td></tr>';
        }
        if ($rows === '') {
            $rows = '<tr><td colspan="4" class="empty">No buckets have been created yet.</td></tr>';
        }

        $capacityWarning = (string) ($info['capacity_warning'] ?? '');
        $warning = $capacityWarning !== '' && $capacityWarning !== 'No low-capacity warning.'
            ? '<div class="notice-warn status-banner" role="status"><strong>Instance capacity warning</strong><br>' . self::e($capacityWarning) . '</div>'
            : '';
        $securityEvents = (string) ($info['security_events_last_24h'] ?? '0');
        $capacity = (string) ($info['configured_instance_capacity'] ?? $info['configured_hosting_capacity'] ?? 'Not configured');
        $capacityBytes = (int) ($info['capacity_bytes'] ?? 0);
        $storageBar = $capacityBytes > 0 ? self::usageBar((int) ($info['used_bytes'] ?? 0), $capacityBytes) : '';
        $onboarding = $buckets === [] ? '<section class="panel" id="get-started" aria-labelledby="get-started-title"><h2 id="get-started-title">Get started</h2><ol class="steps"><li><strong>Create a bucket</strong><span class="muted">A bucket is the container your files live in.</span><a href="/_admin/buckets#create-bucket">Create your first bucket</a></li><li><strong>Choose a bucket</strong><span class="muted">Open a bucket to browse and manage its files.</span><a href="/_admin/buckets">Browse buckets</a></li><li><strong>Create an access key</strong><span class="muted">Keys sign requests from S3 clients; the secret is shown once at creation.</span><a href="/_admin/keys">Create a key</a>, then copy the client settings from <a href="/_admin/connect">Connect</a>.</li></ol></section>' : '';

        $html = self::layout('Dashboard | S3 Server',
        ($flash ? '<div class="flash" role="status">' . self::e((string) $flash) . '</div>' : '') .
        self::pageHeader('Admin dashboard', 'System-wide activity and instance capacity at a glance.', [
            ['Create bucket', '/_admin/buckets#create-bucket'],
            ['Create access key', '/_admin/keys', 'secondary'],
            ['Manage users', '/_admin/users', 'secondary'],
        ]) . '
        ' . $onboarding . $warning . '
        <section class="metric-grid" aria-label="Storage totals">
            <article class="metric-card"><span class="metric-label">Users</span><strong class="metric-value">' . self::e((string) ($info['users'] ?? '0')) . '</strong><span class="metric-note">Registered accounts</span></article>
            <article class="metric-card"><span class="metric-label">Buckets</span><strong class="metric-value">' . self::e((string) ($info['buckets'] ?? '0')) . '</strong><span class="metric-note">Across all users</span></article>
            <article class="metric-card"><span class="metric-label">Objects</span><strong class="metric-value">' . self::e((string) ($info['objects'] ?? '0')) . '</strong><span class="metric-note">Stored files</span></article>
            <article class="metric-card"><span class="metric-label">Storage used</span><strong class="metric-value">' . self::e((string) ($info['actual_storage_used'] ?? '0 B')) . '</strong>' . $storageBar . '</article>
        </section>
        <div class="overview-grid">
            <section class="panel">
                <div class="section-head"><h2>Bucket overview</h2><a href="/_admin/buckets">View all buckets</a></div>
                <div class="table-scroll"><table><thead><tr><th>Bucket</th><th>Owner</th><th class="num">Objects</th><th class="num">Storage</th></tr></thead><tbody>' . $rows . '</tbody></table></div>
            </section>
            <aside>
                <section class="panel"><h2>System status</h2><dl class="system-list">
                    <div><dt>PHP version</dt><dd>' . self::e((string) ($info['php'] ?? 'Unknown')) . '</dd></div>
                    <div><dt>Security events, 24h</dt><dd>' . self::e($securityEvents) . '</dd></div>
                    <div><dt>Allocated quotas</dt><dd>' . self::e((string) ($info['allocated_quotas'] ?? '0 B')) . '</dd></div>
                </dl><p class="hint">Instance capacity is configured in <a href="/_admin/settings">system settings</a>.</p></section>
            </aside>
        </div>');

        return Response::html(200, $html);
    }

    /** @param list<array<string, mixed>> $buckets @param list<array<string, mixed>> $objects @param list<string> $prefixes */
    public static function files(array $user, array $buckets, string $selected, array $objects, string $csrf, string $prefix = '', array $prefixes = []): Response
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $managerBase = self::bucketPath('/_admin/bucket', $selected, $prefix);
        $parent = $prefix === '' ? '' : rtrim((string) dirname(rtrim($prefix, '/')), '.') . (dirname(rtrim($prefix, '/')) === '.' ? '' : '/');
        $crumb = '<a href="' . self::e(self::bucketPath('/_admin/bucket', $selected)) . '">Root</a>';
        $parts = array_filter(explode('/', trim($prefix, '/')), 'strlen');
        $walk = '';
        foreach ($parts as $part) {
            $walk .= $part . '/';
            $crumb .= ' / <a href="' . self::e(self::bucketPath('/_admin/bucket', $selected, $walk)) . '">' . self::e($part) . '</a>';
        }
        $prefixField = '<input type="hidden" name="prefix" value="' . self::e($prefix) . '">';

        $rows = '';
        if ($prefix !== '') {
            $rows .= '<tr class="folder-row"><td colspan="4"><a href="' . self::e(self::bucketPath('/_admin/bucket', $selected, $parent)) . '">↑ Parent folder</a></td></tr>';
        }
        foreach ($prefixes as $folder) {
            $folder = (string) $folder;
            $label = rtrim(substr($folder, strlen($prefix)), '/');
            $rows .= '<tr class="folder-row"><td class="mono"><a href="' . self::e(self::bucketPath('/_admin/bucket', $selected, $folder)) . '">▸ ' . self::e($label) . '/</a></td><td class="muted">Folder</td><td></td><td></td></tr>';
        }
        foreach ($objects as $object) {
            $key = (string) $object['key'];
            $name = substr($key, strlen($prefix));
            $rows .= '<tr data-object-row data-name="' . self::e(mb_strtolower($name, 'UTF-8')) . '" data-size="' . (int) $object['size'] . '" data-modified="' . self::e((string) ($object['lastModified'] ?? '')) . '"><td class="mono object-name">' . self::e($name) . '</td>'
                . '<td class="num">' . self::humanBytes((int) $object['size']) . '</td>'
                . '<td class="mono muted">' . self::e(self::shortDate((string) ($object['lastModified'] ?? ''))) . '</td><td class="actions"><div class="object-actions">'
                . '<button type="button" class="icon-action" data-copy-path="' . self::e($key) . '" title="Copy path" aria-label="Copy path"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V5a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3"/></svg></button>'
                . '<button type="button" class="icon-action" data-copy-object="' . self::e($key) . '" title="Duplicate" aria-label="Duplicate object"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V5a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3"/><path d="M14 11v6m-3-3h6"/></svg></button>'
                . '<form method="post" action="' . self::e($managerBase) . '" target="_blank"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '">'
                . '<input type="hidden" name="bucket" value="' . self::e($selected) . '">' . $prefixField . '<input type="hidden" name="key" value="' . self::e($key) . '">'
                . '<button class="icon-action" name="action" value="download" type="submit" title="Open file" aria-label="Open file"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg></button></form>'
                . '<form method="post" action="' . self::e($managerBase) . '"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '">'
                . '<input type="hidden" name="bucket" value="' . self::e($selected) . '">' . $prefixField . '<input type="hidden" name="key" value="' . self::e($key) . '">'
                . '<button class="icon-action" name="action" value="share" type="submit" title="Create share link" aria-label="Create share link"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.1 0l3-3A5 5 0 0 0 13 2.9l-1.7 1.7"/><path d="M14 11a5 5 0 0 0-7.1 0l-3 3A5 5 0 0 0 11 21.1l1.7-1.7"/></svg></button></form>'
                . '<button type="button" class="icon-action danger" data-delete-object="' . self::e($key) . '" data-name="' . self::e($name) . '" title="Delete object" aria-label="Delete object"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"/></svg></button>'
                . '</div></td></tr>';
        }
        if ($prefixes === [] && $objects === []) {
            $rows .= '<tr><td colspan="4" class="empty">This location is empty. Upload a file to begin.</td></tr>';
        }

        $flashHtml = '';
        if (is_string($flash) && str_starts_with($flash, 'Share link (expires in 1 hour): ')) {
            $url = substr($flash, strlen('Share link (expires in 1 hour): '));
            $flashHtml = '<div class="flash" role="status"><strong>Share link</strong><p>Anyone with this link can download the file for one hour.</p><div class="row"><input aria-label="Share link" readonly value="' . self::e($url) . '"><button class="secondary" type="button" data-copy-url="' . self::e($url) . '">Copy link</button><a class="btn secondary" href="' . self::e($url) . '" target="_blank" rel="noopener">Open link</a></div></div>';
        } elseif ($flash) {
            $flashHtml = '<div class="flash" role="status">' . self::e((string) $flash) . '</div>';
        }

        $upload = '<dialog class="app-dialog" id="upload-dialog" aria-labelledby="upload-title"><div class="dialog-content"><div class="dialog-head"><div><h2 id="upload-title">Upload file</h2><p>Uploads into <code>' . self::e($prefix !== '' ? $prefix : $selected) . '</code>. The file name becomes its object key.</p></div><button type="button" class="dialog-close" data-close-dialog aria-label="Close">×</button></div>'
            . '<form id="upload-form" method="post" action="' . self::e($managerBase) . '" enctype="multipart/form-data"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><input type="hidden" name="bucket" value="' . self::e($selected) . '">' . $prefixField . '<input type="hidden" name="action" value="upload"><label for="f-file">Choose file</label><input id="f-file" type="file" name="file" required aria-label="Choose file"><div id="drop" class="dropzone">Drop a file here or choose it above.</div><progress id="progress" max="100" value="0" hidden></progress><p id="upload-status" class="hint" role="status"></p><div class="dialog-actions"><button type="button" class="secondary" data-close-dialog>Cancel</button><button type="submit" id="upload-btn">Upload</button></div></form></div></dialog>'
            . '<dialog class="app-dialog" id="duplicate-dialog" aria-labelledby="duplicate-title"><div class="dialog-content"><div class="dialog-head"><div><h2 id="duplicate-title">Duplicate object</h2><p>Choose a destination key in this bucket.</p></div><button type="button" class="dialog-close" data-close-dialog aria-label="Close">×</button></div><form method="post" action="' . self::e($managerBase) . '" class="dialog-form"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><input type="hidden" name="action" value="copy"><input type="hidden" name="bucket" value="' . self::e($selected) . '">' . $prefixField . '<input type="hidden" name="key" data-duplicate-source><label for="duplicate-target">New object key</label><input id="duplicate-target" name="target_key" required><div class="dialog-actions"><button type="button" class="secondary" data-close-dialog>Cancel</button><button>Duplicate</button></div></form></div></dialog>'
            . '<dialog class="app-dialog" id="delete-dialog" aria-labelledby="delete-title"><div class="dialog-content"><div class="dialog-head"><div><h2 id="delete-title">Delete object?</h2><p>Delete <strong data-delete-name></strong>? This cannot be undone.</p></div><button type="button" class="dialog-close" data-close-dialog aria-label="Close">×</button></div><form method="post" action="' . self::e($managerBase) . '"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><input type="hidden" name="action" value="delete"><input type="hidden" name="bucket" value="' . self::e($selected) . '">' . $prefixField . '<input type="hidden" name="key" data-delete-key><div class="dialog-actions"><button type="button" class="secondary" data-close-dialog>Cancel</button><button class="danger">Delete object</button></div></form></div></dialog>';
        $emptyPrompt = $selected === '' ? '<div class="panel"><p>Select a bucket from <a href="/_admin/buckets">All buckets</a> to manage its files.</p></div>' : '';
        $headerActions = $selected === '' ? [] : [['Upload file', '#upload-dialog']];
        $html = self::layout('Files | S3 Server', $flashHtml . self::pageHeader('File manager', 'Upload files, organize objects, and create temporary share links.', $headerActions) . ($selected === '' ? $emptyPrompt : ($prefix !== '' ? '<p class="file-breadcrumbs">' . $crumb . '</p>' : ''))
        . ($selected !== '' ? '<section class="panel object-list"><div class="objects-toolbar"><input id="filter" type="search" placeholder="Search files and folders" aria-label="Search files and folders"><select id="sort" aria-label="Sort objects"><option value="">Sort: default</option><option value="name-asc">Name: A to Z</option><option value="name-desc">Name: Z to A</option><option value="size-asc">Size: smallest</option><option value="size-desc">Size: largest</option><option value="modified-desc">Modified: newest</option><option value="modified-asc">Modified: oldest</option></select></div><div class="table-scroll"><table class="object-table"><thead><tr><th>File</th><th class="num">Size</th><th>Modified</th><th class="num">Actions</th></tr></thead><tbody id="object-rows">' . $rows . '</tbody></table></div></section>' . $upload . self::filesScript() : ''));

        return Response::html(200, $html);
    }

    /**
     * @param array{id: int, username: string} $user
     * @param list<array<string, mixed>> $keys
     */
    public static function keys(array $user, array $keys, string $csrf, bool $console = false, array $buckets = [], ?array $adminKeys = null): Response
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        $base = $console ? '/_console' : '/_admin';
        $isUser = $console || (($user['role'] ?? 'admin') !== 'admin');
        $adminOverview = !$isUser && $adminKeys !== null;
        if ($adminOverview) $keys = $adminKeys;
        $columnCount = $adminOverview ? 9 : 8;
        $rows = '';
        foreach ($keys as $k) {
            $allowed = $k['allowed_buckets'] === null ? '*' : implode(', ', (array) $k['allowed_buckets']);
            $enabled = (int) $k['enabled'] === 1;
            $ownerCell = $adminOverview ? '<td>' . self::e((string) ($k['username'] ?? 'Unknown')) . '</td>' : '';
            $rows .= '<tr><td class="mono">' . self::e((string) $k['access_key_id']) . '</td><td>' . self::e((string) $k['description']) . '</td>'
                . $ownerCell . '<td class="mono">' . self::e($allowed) . '</td><td>' . self::e(implode('/', (array) ($k['permissions'] ?? ['read', 'write']))) . '</td>'
                . '<td><span class="status ' . ($enabled ? 'on' : 'bad') . '">' . ($enabled ? 'enabled' : 'disabled') . '</span></td>'
                . '<td class="mono muted">' . self::e((string) ($k['created_at'] ?? '')) . '</td><td class="mono muted">' . self::e((string) ($k['last_used_at'] ?? 'never')) . '</td>'
                . '<td class="actions"><div class="table-actions">'
                . '<button type="button" class="icon-action" data-copy-text="' . self::e((string) $k['access_key_id']) . '" title="Copy key ID" aria-label="Copy key ID"><svg viewBox="0 0 24 24" aria-hidden="true"><rect x="8" y="8" width="12" height="12" rx="2"/><path d="M16 8V5a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3"/></svg></button>'
                . '<button type="button" class="icon-action" data-toggle-key data-id="' . (int) $k['id'] . '" data-key="' . self::e((string) $k['access_key_id']) . '" data-enabled="' . ($enabled ? '0' : '1') . '" data-next-action="' . ($enabled ? 'Disable' : 'Enable') . '" title="' . ($enabled ? 'Disable' : 'Enable') . ' access key" aria-label="' . ($enabled ? 'Disable' : 'Enable') . ' access key"><svg viewBox="0 0 24 24" aria-hidden="true">' . ($enabled ? '<path d="M8 5h3v14H8zM15 5h3v14h-3z"/>' : '<path d="M8 5v14l11-7-11-7Z"/>') . '</svg></button>'
                . '<button type="button" class="icon-action danger" data-revoke-key data-id="' . (int) $k['id'] . '" data-key="' . self::e((string) $k['access_key_id']) . '" title="Revoke access key" aria-label="Revoke access key"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"/></svg></button>'
                . '</div></td></tr>';
        }
        if ($rows === '') $rows = '<tr><td colspan="' . $columnCount . '" class="empty">No access keys yet.</td></tr>';
        $bucketControl = '';
        if ($isUser) {
            if ($buckets === []) {
                $bucketControl = '<div class="notice-warn"><a href="' . $base . '/buckets">Create a bucket</a> first. A key must allow at least one bucket.</div>';
            } else {
                $bucketControl = '<label for="f-allowed">Allowed buckets</label><select id="f-allowed" name="allowed_buckets[]" multiple required size="' . max(2, min(6, count($buckets))) . '">';
                foreach ($buckets as $bucket) $bucketControl .= '<option value="' . self::e((string) $bucket) . '">' . self::e((string) $bucket) . '</option>';
                $bucketControl .= '</select><p class="hint">Choose one or more buckets owned by this account.</p>';
            }
        } else {
            $suggest = '';
            $listAttr = '';
            if ($buckets !== []) {
                $listAttr = ' list="bucket-suggest"';
                $suggest = '<datalist id="bucket-suggest">';
                foreach ($buckets as $bucket) $suggest .= '<option value="' . self::e((string) $bucket) . '">';
                $suggest .= '</datalist>';
            }
            $bucketControl = '<label for="f-allowed">Allowed buckets (comma-separated, empty = all)</label><input id="f-allowed" name="allowed_buckets" class="mono" placeholder="photos, backups"' . $listAttr . '>' . $suggest . '<p class="hint">Leave empty for all buckets.</p>';
        }
        $createDisabled = ($isUser && $buckets === []) ? ' disabled title="Create a bucket first"' : '';
        $flashHtml = '';
        if (is_string($flash) && str_starts_with($flash, 'Created: copy the secret now, it is never shown again: ')) {
            $pair = explode(' / ', substr($flash, strlen('Created: copy the secret now, it is never shown again: ')), 2);
            $newAkid = $pair[0] ?? '';
            $newSecret = $pair[1] ?? '';
            $flashHtml = '<div class="flash"><strong>Key created. Copy the secret now, it is never shown again.</strong>'
                . '<div><label for="f-new-akid">Access key ID</label><div class="row"><input id="f-new-akid" class="mono" readonly value="' . self::e($newAkid) . '">'
                . '<button type="button" class="secondary copy" data-copy="f-new-akid">Copy</button></div>'
                . '<label for="f-new-secret">Secret access key</label><div class="row"><input id="f-new-secret" class="mono" readonly value="' . self::e($newSecret) . '">'
                . '<button type="button" class="secondary copy" data-copy="f-new-secret">Copy</button></div></div></div>';
        } elseif ($flash) {
            $flashHtml = '<div class="flash">' . self::e((string) $flash) . '</div>';
        }
        $copyScript = '<script>(function(){function wire(btn,getText){btn.addEventListener("click",function(){var text=getText();var done=function(){var label=btn.getAttribute("aria-label")||btn.textContent;btn.setAttribute("aria-label","Copied");btn.setAttribute("title","Copied");if(!btn.querySelector("svg"))btn.textContent="Copied";setTimeout(function(){btn.setAttribute("aria-label",label);btn.setAttribute("title",label);if(!btn.querySelector("svg"))btn.textContent=label;},1200);};var fallback=function(){var t=document.createElement("textarea");t.value=text;document.body.appendChild(t);t.select();var copied=false;try{copied=document.execCommand("copy");}catch(e){}document.body.removeChild(t);if(copied)done();};if(navigator.clipboard&&window.isSecureContext){navigator.clipboard.writeText(text).then(done,fallback);}else{fallback();}});}document.querySelectorAll("[data-copy]").forEach(function(btn){var el=document.getElementById(btn.getAttribute("data-copy"));wire(btn,function(){return el.value!==undefined?el.value:el.textContent;});});document.querySelectorAll("[data-copy-text]").forEach(function(btn){wire(btn,function(){return btn.getAttribute("data-copy-text");});});var f=document.getElementById("key-filter"),tb=document.getElementById("key-rows");if(f&&tb)f.addEventListener("input",function(){Array.from(tb.rows).forEach(function(r){r.hidden=!r.textContent.toLowerCase().includes(f.value.toLowerCase());});});})();</script>';
        $body = $flashHtml . self::pageHeader('Access keys', $adminOverview ? 'Manage credentials, permissions, and access across all accounts.' : 'Manage S3 credentials, bucket access, and permissions. A new secret is shown once.', [
            ['Create access key', '#create-key'],
        ])
            . '<section class="panel table-panel"><div class="table-toolbar" role="search"><input id="key-filter" type="search" placeholder="Search keys by ID, name, or bucket" aria-label="Search access keys"></div><div class="table-scroll"><table><thead><tr><th>Key ID</th><th>Name</th>' . ($adminOverview ? '<th>Owner</th>' : '') . '<th>Buckets</th><th>Permissions</th><th>Status</th><th>Created</th><th>Last used</th><th class="num">Actions</th></tr></thead><tbody id="key-rows">' . $rows . '</tbody></table></div></section>'
            . '<dialog class="app-dialog" id="create-key" aria-labelledby="create-key-title"><div class="dialog-content"><div class="dialog-head"><div><h2 id="create-key-title">Create access key</h2><p>The secret is shown once after creation.</p></div><button type="button" class="dialog-close" data-close-dialog aria-label="Close">×</button></div><form method="post" action="' . $base . '/keys"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><input type="hidden" name="action" value="create"><label for="f-desc">Name</label><input id="f-desc" name="description" maxlength="100" placeholder="production app" required>' . $bucketControl
            . '<label for="f-permissions">Permissions</label><select id="f-permissions" name="permissions"><option value="read">Read only</option><option value="read_write" selected>Read and write</option></select><div class="dialog-actions"><button type="button" class="secondary" data-close-dialog>Cancel</button><button type="submit"' . $createDisabled . '>Create key</button></div></form></div></dialog>'
            . '<dialog class="app-dialog" id="toggle-key-dialog" aria-labelledby="toggle-key-title"><div class="dialog-content"><div class="dialog-head"><div><h2 id="toggle-key-title" data-toggle-title>Change key status?</h2><p><span data-toggle-copy>Update the status of</span> <strong data-toggle-key-id></strong>?</p></div><button type="button" class="dialog-close" data-close-dialog aria-label="Close">×</button></div><form method="post" action="' . $base . '/keys"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><input type="hidden" name="action" value="toggle"><input type="hidden" name="id" data-toggle-key-row><input type="hidden" name="enabled" data-toggle-key-enabled><div class="dialog-actions"><button type="button" class="secondary" data-close-dialog>Cancel</button><button type="submit" data-toggle-submit>Update key</button></div></form></div></dialog>'
            . '<dialog class="app-dialog" id="revoke-key-dialog" aria-labelledby="revoke-key-title"><div class="dialog-content"><div class="dialog-head"><div><h2 id="revoke-key-title">Revoke access key?</h2><p>Revoke <strong data-revoke-key-id></strong>? Clients using this key will lose access.</p></div><button type="button" class="dialog-close" data-close-dialog aria-label="Close">×</button></div><form method="post" action="' . $base . '/keys"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" data-revoke-key-row><div class="dialog-actions"><button type="button" class="secondary" data-close-dialog>Cancel</button><button class="danger">Revoke key</button></div></form></div></dialog>'
            . '<script>(function(){var revoke=document.getElementById("revoke-key-dialog"),toggle=document.getElementById("toggle-key-dialog"),create=document.getElementById("create-key");document.querySelectorAll(".page-actions a[href=\"#create-key\"]").forEach(function(b){b.addEventListener("click",function(e){e.preventDefault();create.showModal();});});document.querySelectorAll("[data-revoke-key]").forEach(function(b){b.addEventListener("click",function(){document.querySelector("[data-revoke-key-row]").value=b.dataset.id;document.querySelector("[data-revoke-key-id]").textContent=b.dataset.key;revoke.showModal();});});document.querySelectorAll("[data-toggle-key]").forEach(function(b){b.addEventListener("click",function(){document.querySelector("[data-toggle-key-row]").value=b.dataset.id;document.querySelector("[data-toggle-key-enabled]").value=b.dataset.enabled;document.querySelector("[data-toggle-key-id]").textContent=b.dataset.key;document.querySelector("[data-toggle-title]").textContent=b.dataset.nextAction+" access key?";document.querySelector("[data-toggle-copy]").textContent=b.dataset.nextAction+"";document.querySelector("[data-toggle-submit]").textContent=b.dataset.nextAction+" key";toggle.showModal();});});document.querySelectorAll("[data-close-dialog]").forEach(function(b){b.addEventListener("click",function(){var x=b.closest("dialog");if(x)x.close();});});document.querySelectorAll("dialog.app-dialog").forEach(function(d){d.addEventListener("click",function(e){if(e.target===d)d.close();});});})();</script>'
            . $copyScript;
        return Response::html(200, self::layout('Access keys | S3 Server', $body));
    }

    /**
     * S3 connection details with copy buttons: the panel users paste into
     * AWS CLI, rclone, boto3 and other S3-compatible clients.
     *
     * @param array{id: int, username: string} $user
     * @param list<array<string, mixed>> $keys each with access_key_id, description, secret_access_key
     * @param list<string> $buckets
     */
    public static function connect(
        array $user,
        array $keys,
        array $buckets,
        string $endpoint,
        string $region,
    ): Response {
        $keyOptions = '';
        $keyScopes = [];
        foreach ($keys as $k) {
            $akid = (string) $k['access_key_id'];
            $keyScopes[$akid] = $k['allowed_buckets'] === null ? null : array_values((array) $k['allowed_buckets']);
            $desc = trim((string) ($k['description'] ?? ''));
            $label = $desc !== '' ? $desc . ' (' . $akid . ')' : $akid;
            $keyOptions .= '<option value="' . self::e($akid) . '">' . self::e($label) . '</option>';
        }
        if ($keyOptions === '') {
            $keyOptions = '<option value="" disabled selected>No access keys available. Create one on the Access keys page.</option>';
        }
        $bucketOptions = '<option value="*">* (all buckets)</option>';
        foreach ($buckets as $b) {
            $bucketOptions .= '<option value="' . self::e($b) . '">' . self::e($b) . '</option>';
        }
        $firstAkid = $keys !== [] ? (string) $keys[0]['access_key_id'] : '';
        $noKeysNote = $keys === []
            ? '<p class="notice-warn">No access keys are set up yet. <a href="/_admin/keys">Create an access key</a> to continue.</p>'
            : '';
        $example = 'export AWS_ACCESS_KEY_ID="' . $firstAkid . "\"\n"
            . "export AWS_SECRET_ACCESS_KEY=\"YOUR_SECRET_ACCESS_KEY\"\n"
            . 'aws s3 ls s3:// --endpoint-url "' . $endpoint . '" --region "' . $region . '"';
        $awsExample = "aws s3 ls s3://BUCKET \\\n"
            . '  --endpoint-url ' . escapeshellarg($endpoint) . " \\\n"
            . '  --region ' . escapeshellarg($region);
        $phpExample = '$s3 = new Aws\\S3\\S3Client([' . "\n"
            . "    'version' => 'latest',\n"
            . "    'region' => " . var_export($region, true) . ",\n"
            . "    'endpoint' => " . var_export($endpoint, true) . ",\n"
            . "    'use_path_style_endpoint' => true,\n"
            . "    'credentials' => [\n"
            . "        'key' => getenv('AWS_ACCESS_KEY_ID'),\n"
            . "        'secret' => getenv('AWS_SECRET_ACCESS_KEY'),\n"
            . "    ],\n"
            . "]);";
        $pythonExample = "s3 = boto3.client(\n"
            . "    's3',\n"
            . '    endpoint_url=' . var_export($endpoint, true) . ",\n"
            . '    region_name=' . var_export($region, true) . ",\n"
            . "    config=Config(s3={'addressing_style': 'path'}),\n"
            . ")";
        $javascriptExample = "const client = new S3Client({\n"
            . '  region: ' . json_encode($region, JSON_UNESCAPED_SLASHES) . ",\n"
            . '  endpoint: ' . json_encode($endpoint, JSON_UNESCAPED_SLASHES) . ",\n"
            . "  forcePathStyle: true,\n"
            . "  credentials: {\n"
            . "    accessKeyId: process.env.AWS_ACCESS_KEY_ID,\n"
            . "    secretAccessKey: process.env.AWS_SECRET_ACCESS_KEY,\n"
            . "  },\n"
            . "});";
        $rcloneExample = "rclone config create php-s3 s3 \\\n"
            . "  provider Other \\\n"
            . "  env_auth true \\\n"
            . '  endpoint ' . escapeshellarg($endpoint) . " \\\n"
            . '  region ' . escapeshellarg($region) . " \\\n"
            . "  force_path_style true";

        $body = self::pageHeader('Connection details', 'Configure an S3-compatible client with this endpoint, region, bucket, and access key. Requests use AWS Signature Version 4.') . '
        ' . $noKeysNote . '
        <section class="panel connect-panel" aria-labelledby="connect-settings-title">
            <h2 id="connect-settings-title">Connection settings and credentials</h2>
            <div class="connect-fields">
                <div class="connect-field connect-field-wide"><label for="f-endpoint">Endpoint</label><div class="row"><input id="f-endpoint" class="mono" readonly value="' . self::e($endpoint) . '"><button type="button" class="secondary copy" data-copy="f-endpoint">Copy</button></div></div>
                <div class="connect-field"><label for="f-region">Region</label><div class="row"><input id="f-region" class="mono" readonly value="' . self::e($region) . '"><button type="button" class="secondary copy" data-copy="f-region">Copy</button></div></div>
                <div class="connect-field"><label for="f-bucket">Bucket</label><div class="row"><select id="f-bucket" class="mono">' . $bucketOptions . '</select><button type="button" class="secondary copy" data-copy="f-bucket">Copy</button></div></div>
                <div class="connect-field"><label for="f-keyselect">Access key</label><select id="f-keyselect">' . $keyOptions . '</select></div>
                <div class="connect-field"><label for="f-akid">Access key ID</label><div class="row"><input id="f-akid" class="mono" readonly autocomplete="off" placeholder="Not available" value="' . self::e($firstAkid) . '"><button type="button" class="secondary copy" data-copy="f-akid">Copy</button></div></div>
                <div class="connect-field connect-field-full"><label for="f-secret">Secret access key</label><input id="f-secret" class="mono" readonly autocomplete="off" placeholder="Shown once when created"></div>
            </div>
            <p class="hint">The secret is shown only when created. If it is lost, revoke the key and create another.</p>
        </section>
        <section class="panel connect-panel" aria-labelledby="connect-example-title">
            <h2 id="connect-example-title">Quick start</h2>
            <div class="code-block"><button type="button" class="secondary copy copy-anchor" data-copy="f-example">Copy</button><pre id="f-example">' . self::e($example) . '</pre></div>
            <p class="hint">This command follows the selected key and bucket. Set the environment variables in your shell before running it.</p>
        </section>
        <section class="connect-examples" aria-label="Client examples">
            <details><summary>AWS CLI</summary><pre>' . self::e($awsExample) . '</pre></details>
            <details><summary>PHP SDK</summary><pre>' . self::e($phpExample) . '</pre></details>
            <details><summary>Python boto3</summary><pre>' . self::e($pythonExample) . '</pre></details>
            <details><summary>JavaScript AWS SDK v3</summary><pre>' . self::e($javascriptExample) . '</pre></details>
            <details><summary>rclone</summary><pre>' . self::e($rcloneExample) . '</pre></details>
        </section>
        <script>
        (function () {
            var sel = document.getElementById("f-keyselect");
            function example() {
                var ep = document.getElementById("f-endpoint").value;
                var rg = document.getElementById("f-region").value;
                var bk = document.getElementById("f-bucket").value;
                var ak = document.getElementById("f-akid").value;
                var sk = document.getElementById("f-secret").value || "YOUR_SECRET_ACCESS_KEY";
                var uri = bk === "*" ? "s3://" : "s3://" + bk;
                document.getElementById("f-example").textContent =
                    "export AWS_ACCESS_KEY_ID=\\"" + ak + "\\"\\n" +
                    "export AWS_SECRET_ACCESS_KEY=\\"" + sk + "\\"\\n" +
                    "aws s3 ls " + uri + " --endpoint-url \\"" + ep + "\\" --region \\"" + rg + "\\"";
            }
            function refresh() {
                var v = sel.value;
                document.getElementById("f-akid").value = v;
                document.getElementById("f-secret").value = "";
                var scope = ' . json_encode($keyScopes, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) . '[v];
                var bucket = document.getElementById("f-bucket");
                var previous = bucket.value;
                Array.from(bucket.options).forEach(function (option) {
                    option.hidden = scope !== null && scope !== undefined &&
                        (option.value === "*" || !scope.includes(option.value));
                });
                if (scope !== null && scope !== undefined && !scope.includes(previous)) {
                    bucket.value = scope.length ? scope[0] : "";
                }
                example();
            }
            sel.addEventListener("change", refresh);
            refresh();
            document.getElementById("f-bucket").addEventListener("change", example);
            function fallbackCopy(text) {
                var t = document.createElement("textarea");
                t.value = text;
                t.style.position = "fixed";
                t.style.opacity = "0";
                document.body.appendChild(t);
                t.select();
                try { document.execCommand("copy"); } catch (e) {}
                document.body.removeChild(t);
            }
            document.querySelectorAll("[data-copy]").forEach(function (btn) {
                btn.addEventListener("click", function () {
                    var el = document.getElementById(btn.getAttribute("data-copy"));
                    var text = el.value !== undefined ? el.value : el.textContent;
                    var done = function () {
                        var old = btn.textContent;
                        btn.textContent = "Copied \\u2713";
                        btn.disabled = true;
                        setTimeout(function () {
                            btn.textContent = old;
                            btn.disabled = false;
                        }, 1200);
                    };
                    if (navigator.clipboard && window.isSecureContext) {
                        navigator.clipboard.writeText(text).then(done, function () {
                            fallbackCopy(text);
                            done();
                        });
                    } else {
                        fallbackCopy(text);
                        done();
                    }
                });
            });
        })();
        </script>';

        return Response::html(
            200,
            self::layout('Connection details | S3 Server', $body),
            ['Cache-Control' => 'no-store'],
        );
    }

    public static function consoleOverview(array $user, array $usage, array $buckets): Response
    {
        $quota = $usage['quota_bytes'] === null ? 'No quota set' : self::humanBytes((int) $usage['quota_bytes']);
        $quotaBar = $usage['quota_bytes'] !== null && (int) $usage['quota_bytes'] > 0
            ? self::usageBar((int) ($usage['used_bytes'] ?? 0), (int) $usage['quota_bytes'])
            : '';
        $bucketRows = '';
        foreach (array_slice($buckets, 0, 6) as $b) {
            $bucketRows .= '<tr><td><a class="mono" href="' . self::e(self::bucketPath('/_console/bucket', (string) $b['name'])) . '">' . self::e((string) $b['name']) . '</a></td><td class="num">' . (int) $b['objects'] . '</td><td class="num">' . self::humanBytes((int) $b['bytes']) . '</td></tr>';
        }
        if ($bucketRows === '') $bucketRows = '<tr><td colspan="3" class="empty">Create a bucket to begin storing files.</td></tr>';
        $onboarding = $buckets === [] ? '<section class="panel" id="get-started" aria-labelledby="get-started-title"><h2 id="get-started-title">Get started</h2><ol class="steps"><li><strong>Create a bucket</strong><span class="muted">A bucket is the container your files live in.</span><a href="/_console/buckets#create-bucket">Create your first bucket</a></li><li><strong>Choose a bucket</strong><span class="muted">Open a bucket to browse and manage its files.</span><a href="/_console/buckets">Browse buckets</a></li><li><strong>Create an access key</strong><span class="muted">Keys sign requests from S3 clients; the secret is shown once at creation.</span><a href="/_console/keys">Create a key</a>, then copy the client settings from <a href="/_console/connect">Connect</a>.</li></ol></section>' : '';
        $usedBytes = (int) ($usage['used_bytes'] ?? 0);
        $reservedBytes = (int) ($usage['reserved_bytes'] ?? 0);
        $bucketCount = (int) ($usage['buckets'] ?? count($buckets));
        $objectCount = (int) ($usage['objects'] ?? 0);
        $body = self::pageHeader('Overview', 'Your storage usage, bucket activity, and recent changes.', [
                ['Create bucket', '/_console/buckets'],
                ['Create access key', '/_console/keys', 'secondary'],
            ]) . $onboarding
            . '<section class="metric-grid" aria-label="Account storage totals"><article class="metric-card"><span class="metric-label">Storage used</span><strong class="metric-value">' . self::humanBytes($usedBytes) . '</strong><span class="metric-note">Committed object data</span>' . $quotaBar . '</article><article class="metric-card"><span class="metric-label">Storage quota</span><strong class="metric-value">' . self::e($quota) . '</strong><span class="metric-note">Your account limit</span></article><article class="metric-card"><span class="metric-label">Buckets</span><strong class="metric-value">' . $bucketCount . '</strong><span class="metric-note">In your account</span></article><article class="metric-card"><span class="metric-label">Objects</span><strong class="metric-value">' . $objectCount . '</strong><span class="metric-note">Stored files</span></article></section>'
            . '<div class="overview-grid"><section class="panel"><div class="section-head"><h2>Bucket overview</h2><a href="/_console/buckets">View all buckets</a></div><div class="table-scroll"><table><thead><tr><th>Bucket</th><th class="num">Objects</th><th class="num">Storage</th></tr></thead><tbody>' . $bucketRows . '</tbody></table></div></section><aside><section class="panel"><h2>Account usage</h2><dl class="system-list"><div><dt>In progress</dt><dd>' . self::humanBytes($reservedBytes) . '</dd></div><div><dt>Storage used</dt><dd>' . self::humanBytes($usedBytes) . '</dd></div><div><dt>Quota</dt><dd>' . self::e($quota) . '</dd></div><div><dt>Objects</dt><dd>' . $objectCount . '</dd></div></dl><a href="/_console/activity">View usage and activity</a></section></aside></div>';
        return Response::html(200, self::layout('Overview | S3 Server', $body));
    }

    public static function consoleBuckets(array $user, array $buckets, string $csrf, string $search = ''): Response
    {
        $flash = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
        $search = trim($search);
        $rows = '';
        foreach ($buckets as $b) {
            $name = (string) $b['name'];
            if ($search !== '' && stripos($name, $search) === false) continue;
            $deleteAction = (int) $b['objects'] === 0
                ? '<button type="button" class="icon-action danger" data-delete-bucket data-name="' . self::e($name) . '" aria-label="Delete empty bucket ' . self::e($name) . '" title="Delete empty bucket"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"/></svg></button>'
                : '<span class="muted" title="Only empty buckets can be deleted">Not empty</span>';
            $rows .= '<tr><td class="bucket-name"><a href="' . self::e(self::bucketPath('/_console/bucket', $name)) . '">' . self::e($name) . '</a></td><td class="num">' . (int) $b['objects'] . '</td><td class="num">' . self::humanBytes((int) $b['bytes']) . '</td><td class="mono">' . self::e((string) $b['created_at']) . '</td><td class="actions">' . $deleteAction . '</td></tr>';
        }
        if ($rows === '') $rows = '<tr><td colspan="5" class="empty">' . ($search === '' ? 'No buckets yet. Create one to store your first object.' : 'No buckets match this search.') . '</td></tr>';
        $body = ($flash ? '<div class="flash">' . self::e((string) $flash) . '</div>' : '')
            . self::pageHeader('Buckets', 'Create and manage the private buckets in your account.', [['Create bucket', '#create-bucket']])
            . '<section class="panel table-panel"><form method="get" action="/_console/buckets" class="users-toolbar" role="search"><input name="q" value="' . self::e($search) . '" placeholder="Search buckets" aria-label="Search buckets"><button class="secondary">Search</button></form><div class="table-scroll"><table><thead><tr><th>Bucket</th><th class="num">Objects</th><th class="num">Storage</th><th>Created</th><th class="num">Actions</th></tr></thead><tbody>' . $rows . '</tbody></table></div></section>'
            . '<dialog class="app-dialog" id="create-bucket" aria-labelledby="create-bucket-title"><div class="dialog-content"><div class="dialog-head"><div><h2 id="create-bucket-title">Create bucket</h2><p>Use 3–63 lowercase letters, numbers, dots, or hyphens. Start and end with a letter or number.</p></div><button type="button" class="dialog-close" data-close-dialog aria-label="Close">×</button></div><form method="post" action="/_console/buckets" class="dialog-form"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><input type="hidden" name="action" value="create"><label for="new-console-bucket-name">Bucket name</label><input id="new-console-bucket-name" name="name" class="mono" placeholder="my-bucket-name" pattern="[a-z0-9][a-z0-9.-]{1,61}[a-z0-9]" minlength="3" maxlength="63" autocapitalize="none" spellcheck="false" required><div class="dialog-actions"><button type="button" class="secondary" data-close-dialog>Cancel</button><button>Create bucket</button></div></form></div></dialog>'
            . '<dialog class="app-dialog" id="delete-bucket" aria-labelledby="delete-bucket-title"><div class="dialog-content"><div class="dialog-head"><div><h2 id="delete-bucket-title">Delete empty bucket?</h2><p>Delete <strong data-delete-bucket-name></strong>? Only empty buckets can be removed.</p></div><button type="button" class="dialog-close" data-close-dialog aria-label="Close">×</button></div><form method="post" action="/_console/buckets"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><input type="hidden" name="action" value="delete"><input type="hidden" name="name" data-delete-bucket-name-input><div class="dialog-actions"><button type="button" class="secondary" data-close-dialog>Cancel</button><button class="danger">Delete bucket</button></div></form></div></dialog>'
            . '<script>(function(){var create=document.getElementById("create-bucket"),remove=document.getElementById("delete-bucket");var open=function(d){if(d)d.showModal();};if(window.location.hash==="#create-bucket")open(create);document.querySelectorAll(".page-actions a[href=\"#create-bucket\"]").forEach(function(b){b.addEventListener("click",function(e){e.preventDefault();open(create);});});document.querySelectorAll("[data-delete-bucket]").forEach(function(b){b.addEventListener("click",function(){document.querySelector("[data-delete-bucket-name-input]").value=b.dataset.name;document.querySelector("[data-delete-bucket-name]").textContent=b.dataset.name;open(remove);});});document.querySelectorAll("[data-close-dialog]").forEach(function(b){b.addEventListener("click",function(){var d=b.closest("dialog");if(d)d.close();});});document.querySelectorAll("dialog.app-dialog").forEach(function(d){d.addEventListener("click",function(e){if(e.target===d)d.close();});});})();</script>';
        return Response::html(200, self::layout('Buckets | S3 Server', $body));
    }

    public static function consoleFiles(array $user, array $buckets, string $selected, string $prefix, array $objects, array $prefixes, string $csrf): Response
    {
        $html = (string) self::files($user, $buckets, $selected, $objects, $csrf, $prefix, $prefixes)->body;
        $html = str_replace(['/_admin/bucket', '/_admin/buckets', 'Files | S3 Server'], ['/_console/bucket', '/_console/buckets', 'File manager | S3 Server'], $html);
        return Response::html(200, $html);
    }

    public static function consoleConnect(array $user, array $keys, array $buckets, string $endpoint, string $region): Response
    {
        $metadata = array_map(static fn (array $k): array => ['access_key_id' => $k['access_key_id'], 'description' => $k['description']], $keys);
        $res = self::connect($user, $metadata, $buckets, $endpoint, $region);
        $html = str_replace(['/_admin/keys', '/_admin/connect', '/_admin'], ['/_console/keys', '/_console/connect', '/_console'], (string) $res->body);
        return Response::html(200, $html, ['Cache-Control' => 'no-store']);
    }

    public static function consoleActivity(array $user, array $usage, array $events): Response
    {
        $quota = $usage['quota_bytes'] === null ? 'No quota set' : self::humanBytes((int) $usage['quota_bytes']);
        $used = (int) ($usage['used_bytes'] ?? 0);
        $reserved = (int) ($usage['reserved_bytes'] ?? 0);
        $objects = (int) ($usage['objects'] ?? 0);
        $quotaBar = $usage['quota_bytes'] !== null && (int) $usage['quota_bytes'] > 0
            ? self::usageBar($used, (int) $usage['quota_bytes'])
            : '';
        $body = self::pageHeader('Usage & activity', 'Review storage consumption and changes in your account.')
            . '<section class="metric-grid" aria-label="Account usage"><article class="metric-card"><span class="metric-label">Storage used</span><strong class="metric-value">' . self::humanBytes($used) . '</strong><span class="metric-note">Committed object data</span>' . $quotaBar . '</article><article class="metric-card"><span class="metric-label">In progress</span><strong class="metric-value">' . self::humanBytes($reserved) . '</strong><span class="metric-note">Pending storage operations</span></article><article class="metric-card"><span class="metric-label">Storage quota</span><strong class="metric-value">' . self::e($quota) . '</strong><span class="metric-note">Your account limit</span></article><article class="metric-card"><span class="metric-label">Objects</span><strong class="metric-value">' . $objects . '</strong><span class="metric-note">Stored files</span></article></section>'
            . '<section class="panel table-panel"><div class="table-toolbar" role="search"><input id="activity-filter" type="search" placeholder="Search activity" aria-label="Search activity"></div><div id="activity-table">' . self::auditRows($events) . '</div></section>'
            . '<script>(function(){var f=document.getElementById("activity-filter"),body=document.getElementById("audit-rows");if(f&&body)f.addEventListener("input",function(){var q=f.value.trim().toLowerCase();body.querySelectorAll("tr").forEach(function(row){row.hidden=!row.textContent.toLowerCase().includes(q);});});})();</script>';
        return Response::html(200, self::layout('Usage & activity | S3 Server', $body));
    }

    public static function consoleAccount(array $user, array $sessions, string $csrf, string $currentHash): Response
    {
        $flash = self::consumeFlash();
        $rows = '';
        foreach ($sessions as $s) $rows .= '<tr><td>' . self::e((string) $s['created_at']) . '</td><td>' . self::e((string) ($s['last_seen_at'] ?? '')) . '</td><td>' . self::e((string) ($s['ip_masked'] ?? '')) . '</td><td>' . (hash_equals($currentHash, (string) $s['token_hash']) ? 'This session' : '<form method="post" action="/_console/account"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><input type="hidden" name="action" value="revoke_session"><input type="hidden" name="token_hash" value="' . self::e((string) $s['token_hash']) . '"><button class="danger small">Revoke</button></form>') . '</td></tr>';
        $body = $flash . self::pageHeader('Account settings', 'Update your profile, password, and signed-in sessions.', [
            ['Change password', '#change-password'],
        ]) . '<div class="panel"><form method="post" action="/_console/account"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><input type="hidden" name="action" value="email"><label>Email</label><input type="email" name="email" value="' . self::e((string) ($user['email'] ?? '')) . '"><button>Save profile</button></form></div><div class="panel" id="change-password"><h2>Change password</h2><form method="post" action="/_console/account"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><input type="hidden" name="action" value="password"><label>Current password</label><input type="password" name="current_password" autocomplete="current-password" required><label>New password (10 characters minimum)</label><input type="password" name="new_password" minlength="10" autocomplete="new-password" required><label>Confirm new password</label><input type="password" name="confirm_password" minlength="10" autocomplete="new-password" required><button>Change password</button></form></div><div class="panel"><h2>Active sessions</h2><div class="table-scroll"><table><thead><tr><th>Created</th><th>Last active</th><th>IP</th><th></th></tr></thead><tbody>' . ($rows ?: '<tr><td colspan="4" class="empty">No active sessions recorded.</td></tr>') . '</tbody></table></div><form method="post" action="/_console/account"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><input type="hidden" name="action" value="revoke_others"><button class="secondary">Sign out other sessions</button></form></div>';
        return Response::html(200, self::layout('Account settings | S3 Server', $body), ['Cache-Control' => 'no-store']);
    }

    public static function adminUsers(array $admin, array $users, string $csrf, string $search): Response
    {
        $flash = self::consumeFlash();
        $rows = '';
        foreach ($users as $u) {
            $id = (int) $u['id'];
            $username = (string) $u['username'];
            $email = (string) ($u['email'] ?? '');
            $quota = $u['quota_bytes'] === null ? '' : (string) round((int) $u['quota_bytes'] / 1073741824, 2);
            $rows .= '<tr><td><strong>' . self::e($username) . '</strong>' . ($email !== '' ? '<div class="muted">' . self::e($email) . '</div>' : '') . '</td>'
                . '<td>' . self::e((string) $u['role']) . '</td><td>' . self::e((string) $u['status']) . '</td>'
                . '<td class="num">' . self::humanBytes((int) $u['used_bytes']) . ' / ' . ($u['quota_bytes'] === null ? 'unlimited' : self::humanBytes((int) $u['quota_bytes'])) . '</td>'
                . '<td class="num">' . (int) $u['bucket_count'] . ' / ' . (int) $u['object_count'] . '</td>'
                . '<td>' . self::e((string) ($u['last_login_at'] ?? 'never')) . '</td><td class="actions"><div class="table-actions">'
                . '<button type="button" class="icon-action" data-edit-user data-id="' . $id . '" data-username="' . self::e($username) . '" data-role="' . self::e((string) $u['role']) . '" data-status="' . self::e((string) $u['status']) . '" data-quota="' . self::e($quota) . '" aria-label="Edit ' . self::e($username) . '" title="Edit account policy"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg></button>'
                . '<button type="button" class="icon-action danger" data-revoke-user data-id="' . $id . '" data-username="' . self::e($username) . '" aria-label="Revoke sessions for ' . self::e($username) . '" title="Revoke all sessions"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M20 11a8 8 0 1 1-2.3-5.7"/><path d="M20 4v5h-5"/><path d="M12 8v4l2.5 1.5"/></svg></button>'
                . '</div></td></tr>';
        }

        $safeCsrf = self::e($csrf);
        $body = $flash . self::pageHeader('Users', 'Manage accounts, roles, status, and storage quotas.', [
            ['Create user', '#create-user'],
        ]) . '<section class="panel"><form method="get" action="/_admin/users" class="users-toolbar"><input name="q" value="' . self::e($search) . '" placeholder="Search username or email" aria-label="Search username or email"><button class="secondary">Search</button></form>'
            . '<div class="table-scroll"><table><thead><tr><th>Account</th><th>Role</th><th>Status</th><th class="num">Storage</th><th class="num">Buckets / objects</th><th>Last login</th><th class="num">Actions</th></tr></thead><tbody>' . ($rows ?: '<tr><td colspan="7" class="empty">No accounts found.</td></tr>') . '</tbody></table></div></section>'
            . '<dialog class="app-dialog" id="create-user" aria-labelledby="create-user-title"><div class="dialog-content"><div class="dialog-head"><div><h2 id="create-user-title">Create user</h2><p>Create an account and assign its storage quota.</p></div><button type="button" class="dialog-close" data-close-dialog aria-label="Close">×</button></div>'
            . '<form method="post" action="/_admin/users" class="dialog-form"><input type="hidden" name="_csrf" value="' . $safeCsrf . '"><input type="hidden" name="action" value="create"><label>Username</label><input name="username" autocomplete="off" required><label>Email (optional)</label><input name="email" type="email" autocomplete="email"><label>Temporary password</label><input name="password" type="password" minlength="10" autocomplete="new-password" required><label>Quota (GiB)</label><input name="quota_gib" type="number" min="0" step="0.01" required><p class="hint">Provide the temporary password privately; ask the user to change it after signing in.</p><div class="dialog-actions"><button type="button" class="secondary" data-close-dialog>Cancel</button><button>Create account</button></div></form></div></dialog>'
            . '<dialog class="app-dialog" id="edit-user" aria-labelledby="edit-user-title"><div class="dialog-content"><div class="dialog-head"><div><h2 id="edit-user-title">Edit account</h2><p>Update the role, status, and storage quota for <strong data-edit-username></strong>.</p></div><button type="button" class="dialog-close" data-close-dialog aria-label="Close">×</button></div>'
            . '<form method="post" action="/_admin/users" class="dialog-form"><input type="hidden" name="_csrf" value="' . $safeCsrf . '"><input type="hidden" name="action" value="policy"><input type="hidden" name="id" data-edit-id><label>Role</label><select name="role" data-edit-role><option value="user">User</option><option value="admin">Administrator</option></select><label>Status</label><select name="status" data-edit-status><option value="active">Active</option><option value="pending">Pending</option><option value="suspended">Suspended</option><option value="disabled">Disabled</option></select><label>Quota (GiB, empty for unlimited)</label><input name="quota_gib" type="number" min="0" step="0.01" data-edit-quota><div class="dialog-actions"><button type="button" class="secondary" data-close-dialog>Cancel</button><button>Save changes</button></div></form></div></dialog>'
            . '<dialog class="app-dialog" id="revoke-user" aria-labelledby="revoke-user-title"><div class="dialog-content"><div class="dialog-head"><div><h2 id="revoke-user-title">Revoke sessions?</h2><p>This will sign <strong data-revoke-username></strong> out of all active sessions. They will need to sign in again.</p></div><button type="button" class="dialog-close" data-close-dialog aria-label="Close">×</button></div>'
            . '<form method="post" action="/_admin/users"><input type="hidden" name="_csrf" value="' . $safeCsrf . '"><input type="hidden" name="action" value="revoke_sessions"><input type="hidden" name="id" data-revoke-id><div class="dialog-actions"><button type="button" class="secondary" data-close-dialog>Cancel</button><button class="danger">Revoke sessions</button></div></form></div></dialog>'
            . '<script>(function(){var create=document.getElementById("create-user"),edit=document.getElementById("edit-user"),revoke=document.getElementById("revoke-user");var open=function(d){if(d)d.showModal();};document.querySelectorAll(".page-actions a[href=\"#create-user\"]").forEach(function(b){b.addEventListener("click",function(e){e.preventDefault();open(create);});});document.querySelectorAll("[data-edit-user]").forEach(function(b){b.addEventListener("click",function(){document.querySelector("[data-edit-id]").value=b.dataset.id;document.querySelector("[data-edit-username]").textContent=b.dataset.username;document.querySelector("[data-edit-role]").value=b.dataset.role;document.querySelector("[data-edit-status]").value=b.dataset.status;document.querySelector("[data-edit-quota]").value=b.dataset.quota;open(edit);});});document.querySelectorAll("[data-revoke-user]").forEach(function(b){b.addEventListener("click",function(){document.querySelector("[data-revoke-id]").value=b.dataset.id;document.querySelector("[data-revoke-username]").textContent=b.dataset.username;open(revoke);});});document.querySelectorAll("[data-close-dialog]").forEach(function(b){b.addEventListener("click",function(){var d=b.closest("dialog");if(d)d.close();});});document.querySelectorAll("dialog.app-dialog").forEach(function(d){d.addEventListener("click",function(e){if(e.target===d)d.close();});});})();</script>';
        return Response::html(200, self::layout('Users | S3 Server', $body));
    }

    public static function adminBuckets(array $admin, array $buckets, string $csrf, string $search = ''): Response
    {
        $flash = self::consumeFlash();
        $search = trim($search);
        $rows = '';
        foreach ($buckets as $b) {
            $bucketName = (string) $b['name'];
            $ownerName = (string) $b['username'];
            if ($search !== '' && stripos($bucketName . ' ' . $ownerName, $search) === false) {
                continue;
            }
            $ownsBucket = isset($b['owner_id'], $admin['id']) && (int) $b['owner_id'] === (int) $admin['id'];
            $nameCell = $ownsBucket
                ? '<a href="' . self::e(self::bucketPath('/_admin/bucket', $bucketName)) . '">' . self::e($bucketName) . '</a>'
                : self::e($bucketName);
            $deleteAction = (int) $b['objects'] === 0
                ? '<button type="button" class="icon-action danger" data-delete-bucket data-id="' . (int) $b['id'] . '" data-name="' . self::e($bucketName) . '" aria-label="Delete empty bucket ' . self::e($bucketName) . '" title="Delete empty bucket"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18M8 6V4h8v2m3 0-1 14H6L5 6m4 4v6m6-6v6"/></svg></button>'
                : '<span class="muted" aria-label="Bucket is not empty"></span>';
            $rows .= '<tr><td class="bucket-name">' . $nameCell . '</td><td>' . self::e($ownerName) . '</td>'
                . '<td class="num">' . (int) $b['objects'] . '</td><td class="num">' . self::humanBytes((int) $b['bytes']) . '</td>'
                . '<td>' . self::e((string) $b['created_at']) . '</td><td class="actions">' . $deleteAction . '</td></tr>';
        }
        $body = $flash . self::pageHeader('Buckets', 'Manage bucket ownership and storage across all accounts.', [
            ['Create bucket', '#create-bucket'],
        ]) . '<section class="panel" id="all-buckets"><form method="get" action="/_admin/buckets" class="users-toolbar"><input name="q" value="' . self::e($search) . '" placeholder="Search bucket or owner" aria-label="Search bucket or owner"><button class="secondary">Search</button></form>'
            . '<div class="table-scroll"><table><thead><tr><th>Bucket</th><th>Owner</th><th class="num">Objects</th><th class="num">Storage</th><th>Created</th><th class="num">Actions</th></tr></thead><tbody>'
            . ($rows ?: '<tr><td colspan="6" class="empty">' . ($search === '' ? 'No buckets yet. Create your first bucket.' : 'No buckets match this search.') . '</td></tr>')
            . '</tbody></table></div><p class="hint">Bucket names open the file manager when the bucket belongs to your admin account. Other users’ files stay private to their accounts.</p></section>'
            . '<dialog class="app-dialog" id="create-bucket" aria-labelledby="create-bucket-title"><div class="dialog-content"><div class="dialog-head"><div><h2 id="create-bucket-title">Create bucket</h2><p>Use 3–63 lowercase letters, numbers, dots, or hyphens. Start and end with a letter or number.</p></div><button type="button" class="dialog-close" data-close-dialog aria-label="Close">×</button></div>'
            . '<form method="post" action="/_admin/buckets" class="dialog-form"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><input type="hidden" name="action" value="create"><label for="new-bucket-name">Bucket name</label><input id="new-bucket-name" name="name" class="mono" placeholder="my-bucket-name" pattern="[a-z0-9][a-z0-9.-]{1,61}[a-z0-9]" minlength="3" maxlength="63" autocapitalize="none" spellcheck="false" required><div class="dialog-actions"><button type="button" class="secondary" data-close-dialog>Cancel</button><button>Create bucket</button></div></form></div></dialog>'
            . '<dialog class="app-dialog" id="delete-bucket" aria-labelledby="delete-bucket-title"><div class="dialog-content"><div class="dialog-head"><div><h2 id="delete-bucket-title">Delete empty bucket?</h2><p>Delete <strong data-delete-bucket-name></strong>? Only empty buckets can be removed.</p></div><button type="button" class="dialog-close" data-close-dialog aria-label="Close">×</button></div>'
            . '<form method="post" action="/_admin/buckets"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><input type="hidden" name="id" data-delete-bucket-id><div class="dialog-actions"><button type="button" class="secondary" data-close-dialog>Cancel</button><button class="danger">Delete bucket</button></div></form></div></dialog>'
            . '<script>(function(){var create=document.getElementById("create-bucket"),remove=document.getElementById("delete-bucket");var open=function(d){if(d)d.showModal();};if(window.location.hash==="#create-bucket")open(create);document.querySelectorAll(".page-actions a[href=\"#create-bucket\"]").forEach(function(b){b.addEventListener("click",function(e){e.preventDefault();open(create);});});document.querySelectorAll("[data-delete-bucket]").forEach(function(b){b.addEventListener("click",function(){document.querySelector("[data-delete-bucket-id]").value=b.dataset.id;document.querySelector("[data-delete-bucket-name]").textContent=b.dataset.name;open(remove);});});document.querySelectorAll("[data-close-dialog]").forEach(function(b){b.addEventListener("click",function(){var d=b.closest("dialog");if(d)d.close();});});document.querySelectorAll("dialog.app-dialog").forEach(function(d){d.addEventListener("click",function(e){if(e.target===d)d.close();});});})();</script>';
        return Response::html(200, self::layout('Buckets | S3 Server', $body));
    }

    public static function adminStorage(array $admin, array $usage, ?int $capacity, string $csrf): Response
    {
        $rows = ''; $used = 0; $allocated = 0;
        foreach ($usage as $u) { $used += (int) $u['used_bytes']; if ($u['quota_bytes'] !== null) $allocated += (int) $u['quota_bytes']; $rows .= '<tr data-usage-row><td>' . self::e((string) $u['username']) . '</td><td class="num">' . self::humanBytes((int) $u['used_bytes']) . '</td><td class="num">' . self::humanBytes((int) $u['reserved_bytes']) . '</td><td class="num">' . ($u['quota_bytes'] === null ? 'unlimited' : self::humanBytes((int) $u['quota_bytes'])) . '</td></tr>'; }
        $capacityBar = $capacity !== null && $capacity > 0 ? self::usageBar($used, $capacity) : '';
        return Response::html(200, self::layout('Storage | S3 Server', self::pageHeader('Storage & quotas', 'Review actual usage, allocated quotas, and instance capacity.', [
            ['System settings', '/_admin/settings'],
        ]) . '<section class="metric-grid metric-grid-three" aria-label="Instance storage metrics"><article class="metric-card"><span class="metric-label">Actual object bytes</span><strong class="metric-value">' . self::humanBytes($used) . '</strong><span class="metric-note">Committed object data</span></article><article class="metric-card"><span class="metric-label">Allocated quotas</span><strong class="metric-value">' . self::humanBytes($allocated) . '</strong><span class="metric-note">Combined user storage limits</span></article><article class="metric-card"><span class="metric-label">Instance capacity</span><strong class="metric-value">' . ($capacity === null ? 'Not configured' : self::humanBytes($capacity)) . '</strong>' . $capacityBar . '</article></section><section class="panel"><form class="users-toolbar" role="search" onsubmit="return false"><input type="search" id="usage-filter" placeholder="Search accounts" aria-label="Search accounts"></form><div class="table-scroll"><table><thead><tr><th>User</th><th class="num">Used</th><th class="num">Reserved</th><th class="num">Quota</th></tr></thead><tbody>' . ($rows ?: '<tr><td colspan="4" class="empty">No accounts.</td></tr>') . '</tbody></table></div></section><script>(function(){var f=document.getElementById("usage-filter");if(f)f.addEventListener("input",function(){var q=f.value.trim().toLowerCase();document.querySelectorAll("[data-usage-row]").forEach(function(r){r.hidden=!r.cells[0].textContent.toLowerCase().includes(q);});});})();</script>'));
    }

    public static function adminSecurity(array $admin, array $keys, string $csrf): Response
    {
        return self::keys($admin, [], $csrf, false, [], $keys);
    }

    public static function adminAudit(array $admin, array $events): Response
    {
        return Response::html(200, self::layout('Audit logs | S3 Server', self::pageHeader('Audit logs', 'Inspect account, security, and storage events across the system.', [
            ['Access keys', '/_admin/keys'],
        ]) . '<section class="panel table-panel"><div class="table-toolbar" role="search"><input id="filter" type="search" placeholder="Search events by time, type, account, or IP" aria-label="Search audit events"></div>' . self::auditRows($events) . '</section>'
            . '<script>(function(){var f=document.getElementById("filter"),tb=document.getElementById("audit-rows");if(f&&tb)f.addEventListener("input",function(){Array.from(tb.rows).forEach(function(r){r.hidden=!r.textContent.toLowerCase().includes(f.value.toLowerCase());});});})();</script>'), ['Cache-Control' => 'no-store']);
    }

    public static function adminSettings(array $admin, ?int $capacity, string $csrf, bool $registrationEnabled = false): Response
    {
        $flash = self::consumeFlash();
        $gib = $capacity === null ? '' : (string) round($capacity / 1073741824, 2);
        return Response::html(200, self::layout('System settings | S3 Server', $flash . self::pageHeader('System settings', 'Configure instance capacity and account registration.', [
            ['Audit logs', '/_admin/audit'],
        ]) . '<div class="panel"><form method="post" action="/_admin/settings"><input type="hidden" name="_csrf" value="' . self::e($csrf) . '"><label for="capacity">Instance capacity (GiB)</label><input id="capacity" name="capacity_gib" type="number" min="0" step="0.01" value="' . self::e($gib) . '" placeholder="Leave empty if unknown"><p class="hint">Set the overall storage capacity available to this instance. This value is used for capacity reporting and warnings.</p><label><input type="checkbox" name="public_registration" value="1" style="width:auto"' . ($registrationEnabled ? ' checked' : '') . '> Allow public account requests</label><p class="hint">Requests remain pending until an administrator activates the account and sets a quota. Off by default.</p><button>Save settings</button></form></div>'));
    }

    private static function auditRows(array $events): string
    {
        $rows = '';
        foreach ($events as $e) $rows .= '<tr><td class="mono">' . self::e((string) ($e['event_at'] ?? '')) . '</td><td>' . self::e((string) ($e['event_type'] ?? '')) . '</td><td>' . self::e((string) ($e['username'] ?? '')) . '</td><td class="mono">' . self::e((string) ($e['ip_masked'] ?? '')) . '</td><td class="mono">' . self::e((string) ($e['details_json'] ?? '')) . '</td></tr>';
        return '<div class="table-scroll"><table><thead><tr><th>Time</th><th>Event</th><th>Account</th><th>IP</th><th>Details</th></tr></thead><tbody id="audit-rows">' . ($rows ?: '<tr><td colspan="5" class="empty">No recent activity.</td></tr>') . '</tbody></table></div>';
    }

    public static function throttled(int $retryAfter): string
    {
        $minutes = max(1, (int) ceil($retryAfter / 60));

        return self::layout('Too many attempts | S3 Server', '
        <div class="panel narrow">
            <h1>Too many attempts</h1>
            <div class="notice-warn"><p>Too many sign-in attempts. Try again in about
               <strong>' . $minutes . ' minute(s)</strong>
               (or ' . $retryAfter . ' seconds).</p></div>
        </div>');
    }

    public static function error(string $message): Response
    {
        return Response::html(500, self::layout('Error | S3 Server',
            self::pageHeader('Error', 'The request could not be completed.')
            . '<div class="panel"><div class="err">' . self::e($message) . '</div></div>'));
    }

    public static function notFound(): Response
    {
        return Response::html(404, self::layout('Not found | S3 Server',
            self::pageHeader('Not found', 'The page you requested does not exist.')));
    }

    private static function bucketPath(string $base, string $bucket, string $prefix = ''): string
    {
        $segments = [rtrim($base, '/'), rawurlencode($bucket)];
        if ($prefix !== '') {
            foreach (array_filter(explode('/', trim($prefix, '/')), 'strlen') as $part) {
                $segments[] = rawurlencode($part);
            }
        }
        $path = implode('/', $segments);
        return $prefix === '' ? $path : $path . '/';
    }

    /**
     * Shared file-manager behaviour (filter, sort, copy, duplicate, drop-zone
     * upload with progress), identical on the admin and console pages.
     */
    private static function filesScript(): string
    {
        return '<script>(function(){'
            . 'var uploadDialog=document.getElementById("upload-dialog");document.querySelectorAll(".page-actions a[href=\"#upload-dialog\"]").forEach(function(b){b.addEventListener("click",function(e){e.preventDefault();if(uploadDialog)uploadDialog.showModal();});});'
            . 'var tb=document.getElementById("object-rows"),f=document.getElementById("filter");'
            . 'var copy=function(text,done){if(navigator.clipboard&&navigator.clipboard.writeText){navigator.clipboard.writeText(text).then(done,function(){fallback(text,done);});}else fallback(text,done);};'
            . 'var fallback=function(text,done){var t=document.createElement("textarea");t.value=text;t.style.position="fixed";t.style.opacity="0";document.body.appendChild(t);t.select();try{document.execCommand("copy");}catch(e){}t.remove();if(done)done();};'
            . 'if(f&&tb)f.addEventListener("input",function(){Array.from(tb.rows).forEach(function(r){r.hidden=!r.textContent.toLowerCase().includes(f.value.toLowerCase());});});'
            . 'var s=document.getElementById("sort");if(s&&tb)s.addEventListener("change",function(){var mode=s.value,rows=Array.from(tb.querySelectorAll("[data-object-row]"));rows.sort(function(a,b){var n=0;if(mode.indexOf("name")===0)n=a.dataset.name.localeCompare(b.dataset.name);else if(mode.indexOf("size")===0)n=(Number(a.dataset.size)||0)-(Number(b.dataset.size)||0);else if(mode.indexOf("modified")===0)n=a.dataset.modified.localeCompare(b.dataset.modified);return mode.endsWith("desc")?-n:n;});rows.forEach(function(r){tb.appendChild(r);});});'
            . 'document.querySelectorAll("[data-copy-path]").forEach(function(b){b.addEventListener("click",function(){copy(b.dataset.copyPath,function(){b.title="Copied";b.setAttribute("aria-label","Copied path");setTimeout(function(){b.title="Copy path";b.setAttribute("aria-label","Copy path");},1200);});});});'
            . 'document.querySelectorAll("[data-copy-url]").forEach(function(b){b.addEventListener("click",function(){copy(b.dataset.copyUrl,function(){b.textContent="Copied";});});});'
            . 'var duplicate=document.getElementById("duplicate-dialog"),remove=document.getElementById("delete-dialog");'
            . 'document.querySelectorAll("[data-copy-object]").forEach(function(b){b.addEventListener("click",function(){document.querySelector("[data-duplicate-source]").value=b.dataset.copyObject;var target=document.getElementById("duplicate-target");target.value=b.dataset.copyObject;duplicate.showModal();target.focus();target.select();});});'
            . 'document.querySelectorAll("[data-delete-object]").forEach(function(b){b.addEventListener("click",function(){document.querySelector("[data-delete-key]").value=b.dataset.deleteObject;document.querySelector("[data-delete-name]").textContent=b.dataset.name;remove.showModal();});});'
            . 'document.querySelectorAll("[data-close-dialog]").forEach(function(b){b.addEventListener("click",function(){var d=b.closest("dialog");if(d)d.close();});});document.querySelectorAll("dialog.app-dialog").forEach(function(d){d.addEventListener("click",function(e){if(e.target===d)d.close();});});'
            . 'var d=document.getElementById("drop"),i=document.getElementById("f-file"),form=document.getElementById("upload-form"),btn=document.getElementById("upload-btn"),status=document.getElementById("upload-status");'
            . 'if(d&&form){d.addEventListener("dragover",function(e){e.preventDefault();d.classList.add("drag");});d.addEventListener("dragleave",function(){d.classList.remove("drag");});d.addEventListener("drop",function(e){e.preventDefault();d.classList.remove("drag");if(e.dataTransfer.files.length){i.files=e.dataTransfer.files;form.requestSubmit();}});}'
            . 'if(form){form.addEventListener("submit",function(e){if(!window.XMLHttpRequest)return;e.preventDefault();'
            . 'var x=new XMLHttpRequest(),p=document.getElementById("progress"),file=i&&i.files[0];p.hidden=false;if(btn)btn.disabled=true;'
            . 'x.upload.onprogress=function(ev){if(ev.lengthComputable){p.value=Math.round(ev.loaded/ev.total*100);if(status&&file)status.textContent="Uploading "+file.name+" ("+p.value+"%)";}};'
            . 'x.onload=function(){if(x.status>=200&&x.status<400){location.reload();}else{if(btn)btn.disabled=false;if(status)status.textContent="Upload failed ("+x.status+"). Check your quota and upload limit.";}};'
            . 'x.onerror=function(){if(btn)btn.disabled=false;if(status)status.textContent="Upload failed. Check the connection and try again.";};'
            // A named control can shadow form.action (the upload form has name="action").
            // Read the literal action attribute so XHR targets the actual route.
            . 'x.open("POST",form.getAttribute("action"));x.send(new FormData(form));});}'
            . '})();</script>';
    }

    /** Storage usage bar; warn tone at 75%, danger at 90%. */
    private static function usageBar(int $used, int $limit): string
    {
        $limit = max(1, $limit);
        $pct = min(100, (int) round($used * 100 / $limit));
        $tone = $pct >= 90 ? ' danger' : ($pct >= 75 ? ' warn' : '');

        return '<div class="bar' . $tone . '" role="img" aria-label="Storage: ' . $pct . '% of the limit in use">'
            . '<span style="width:' . $pct . '%"></span></div>';
    }

    /** ISO-8601 listing timestamp (2026-10-13T10:00:00.000Z) → 2026-10-13 10:00:00 */
    private static function shortDate(string $iso): string
    {
        return str_replace(['T', '.000Z'], [' ', ''], $iso);
    }

    private static function layout(string $title, string $body, bool $withSidebar = true, bool $splitAuth = false): string
    {
        $authenticated = $withSidebar && isset($_SESSION['user_id']);
        $isAdmin = (($_SESSION['role'] ?? 'admin') === 'admin');
        $home = $isAdmin ? '/_admin' : '/_console';
        $label = $isAdmin ? 'Admin' : 'Console';
        $brandName = $isAdmin ? 'Administration' : 'Workspace';
        $themeControl = '<label class="appearance-control" for="theme-select"><span class="appearance-label"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg>Appearance</span><select id="theme-select" aria-label="Color theme"><option value="system">System</option><option value="light">Light</option><option value="dark">Dark</option></select></label>';

        if ($splitAuth) {
            $page = '<div class="auth-split">' . $body . '<div class="auth-theme">' . $themeControl . '</div></div>';
        } elseif ($authenticated) {
            $groups = $isAdmin ? [
                'Workspace' => [
                    ['/_admin', 'Dashboard', 'home'],
                    ['/_admin/users', 'Users', 'users'],
                ],
                'Storage' => [
                    ['/_admin/buckets', 'All buckets', 'bucket'],
                    ['/_admin/storage', 'Instance capacity', 'storage'],
                ],
                'Access' => [
                    ['/_admin/keys', 'Access keys', 'key'],
                    ['/_admin/connect', 'Connect', 'connect'],
                ],
                'System' => [
                    ['/_admin/audit', 'Audit log', 'activity'],
                    ['/_admin/settings', 'Settings', 'settings'],
                ],
            ] : [
                'Workspace' => [
                    ['/_console', 'Overview', 'home'],
                    ['/_console/buckets', 'Buckets', 'bucket'],
                ],
                'Access' => [
                    ['/_console/keys', 'Access keys', 'key'],
                    ['/_console/connect', 'Connect', 'connect'],
                ],
                'Account' => [
                    ['/_console/activity', 'Usage & activity', 'activity'],
                    ['/_console/account', 'Account settings', 'user'],
                ],
            ];
            $nav = '';
            foreach ($groups as $heading => $items) {
                $nav .= '<section class="nav-group"><h2 class="nav-heading">' . self::e($heading) . '</h2>';
                foreach ($items as [$href, $itemLabel, $icon]) {
                    $nav .= self::navLink($href, $itemLabel, $icon);
                }
                $nav .= '</section>';
            }
            $username = (string) ($_SESSION['username'] ?? 'Account');
            preg_match('/^./us', $username, $initialMatch);
            $initial = strtoupper($initialMatch[0] ?? 'A');
            $roleLabel = $isAdmin ? 'Administrator' : 'User account';
            $csrf = self::e(self::sessionCsrf());
            $sidebar = '<aside class="rail" aria-label="' . $label . ' navigation"><div class="rail-inner">'
                . '<div class="brand-row"><div class="brand"><span class="brand-logo" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M4 7.5 12 3l8 4.5v9L12 21l-8-4.5z"/><path d="m4.5 7.8 7.5 4.3 7.5-4.3M12 12.1V21M8 5.3l8 4.5"/></svg></span><span class="brand-name">' . $brandName . '</span></div>'
                . '<button type="button" class="sidebar-toggle" id="sidebar-toggle" aria-label="Collapse sidebar" title="Collapse sidebar" aria-expanded="true"><svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="4" width="17" height="16" rx="2"/><path d="M9 4v16m7-11-3 3 3 3"/></svg></button></div>'
                . '<nav class="sidebar-nav" aria-label="' . $label . '">' . $nav . '</nav>'
                . '<div class="sidebar-profile"><details class="profile-menu"><summary class="profile-trigger" aria-label="Profile and preferences" title="Profile and preferences">'
                . '<span class="avatar" aria-hidden="true">' . self::e($initial) . '</span><span class="profile-copy"><strong>' . self::e($username) . '</strong><span>' . $roleLabel . '</span></span><span class="profile-chevron" aria-hidden="true">⌃</span></summary>'
                . '<div class="profile-popover"><div class="profile-identity"><strong>' . self::e($username) . '</strong><span>' . $roleLabel . '</span></div>'
                . $themeControl . '<form class="profile-signout" method="post" action="/_admin/logout"><input type="hidden" name="_csrf" value="' . $csrf . '"><button class="ghost" type="submit">Sign out</button></form></div></details></div>'
                . '</div></aside>';
            $page = '<div class="app-shell">' . $sidebar . '<div class="app-content"><main id="main" tabindex="-1">' . $body . '</main></div></div>';
        } else {
            $page = '<header class="public-header"><a class="brand" href="/"><span class="mark" aria-hidden="true"></span>S3 Server</a>' . $themeControl . '</header><main id="main" tabindex="-1">' . $body . '</main>';
        }

        return '<!doctype html><html lang="en" data-theme="light"><head><meta charset="utf-8">'
            . '<meta name="viewport" content="width=device-width, initial-scale=1"><link rel="icon" type="image/svg+xml" href="/_admin/assets/favicon.svg">'
            . '<title>' . self::e($title) . '</title><script>(function(){try{var p=localStorage.getItem("php-s3-theme")||"system";var d=p==="dark"||(p==="system"&&window.matchMedia&&window.matchMedia("(prefers-color-scheme: dark)").matches);document.documentElement.dataset.theme=d?"dark":"light";var s=localStorage.getItem("php-s3-sidebar-collapsed");document.documentElement.dataset.sidebar=s==="1"?"collapsed":(s==="0"?"expanded":((window.matchMedia&&window.matchMedia("(max-width: 640px)").matches)?"collapsed":"expanded"));}catch(e){document.documentElement.dataset.theme="light";document.documentElement.dataset.sidebar="expanded";}})();</script><style>' . self::CSS . '</style></head><body>'
            . '<a class="skip" href="#main">Skip to content</a>' . $page
            . '<script>(function(){var root=document.documentElement,t=document.getElementById("theme-select");if(t){try{t.value=localStorage.getItem("php-s3-theme")||"system";}catch(e){}t.addEventListener("change",function(){var p=t.value;try{if(p==="system")localStorage.removeItem("php-s3-theme");else localStorage.setItem("php-s3-theme",p);}catch(e){}var d=p==="dark"||(p==="system"&&window.matchMedia&&window.matchMedia("(prefers-color-scheme: dark)").matches);root.dataset.theme=d?"dark":"light";});}'
            . 'var b=document.getElementById("sidebar-toggle");if(b){function sync(){var collapsed=root.dataset.sidebar==="collapsed";b.setAttribute("aria-expanded",collapsed?"false":"true");b.setAttribute("aria-label",collapsed?"Expand sidebar":"Collapse sidebar");b.title=collapsed?"Expand sidebar":"Collapse sidebar";}sync();b.addEventListener("click",function(){var collapsed=root.dataset.sidebar!=="collapsed";root.dataset.sidebar=collapsed?"collapsed":"expanded";try{localStorage.setItem("php-s3-sidebar-collapsed",collapsed?"1":"0");}catch(e){}sync();});}'
            . 'var path=window.location.pathname,bucketPage=path.indexOf("/_admin/bucket/")===0||path.indexOf("/_console/bucket/")===0;document.querySelectorAll(".nav-link").forEach(function(a){var href=a.getAttribute("href");if((bucketPage&&(href==="/_admin/buckets"||href==="/_console/buckets"))||path===href||(href!=="/_admin"&&href!=="/_console"&&path.indexOf(href+"/")===0)){a.setAttribute("aria-current","page");}});})();</script></body></html>';
    }

    /** Render a shared title, description, and action row for app pages. */
    private static function pageHeader(string $title, string $description, array $actions = []): string
    {
        $buttons = '';
        foreach ($actions as $i => $action) {
            [$label, $href] = $action;
            $style = $action[2] ?? ($i === 0 ? '' : 'secondary');
            $buttons .= '<a class="btn' . ($style !== '' ? ' ' . self::e($style) : '') . '" href="' . self::e($href) . '">' . self::e($label) . '</a>';
        }
        return '<header class="page-head"><div><h1>' . self::e($title) . '</h1><p class="muted">' . self::e($description) . '</p></div>'
            . ($buttons !== '' ? '<div class="page-actions">' . $buttons . '</div>' : '') . '</header>';
    }

    /** Render a grouped sidebar link with a small inline line icon. */
    private static function navLink(string $href, string $label, string $icon): string
    {
        $paths = [
            'home' => 'M3 10.8 12 3l9 7.8M5.5 9v11h13V9M9 20v-6h6v6',
            'users' => 'M16 21v-2a4 4 0 0 0-4-4H7a4 4 0 0 0-4 4v2M9.5 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM20 8v6M23 11h-6',
            'bucket' => 'M4 8h16l-1.3 12H5.3L4 8ZM3 4h18l-1 4H4L3 4ZM9 12v4M15 12v4',
            'storage' => 'M4 5h16v14H4zM4 9h16M8 7h.01M8 12h.01M8 16h.01M12 12h5M12 16h5',
            'files' => 'M6 3h8l4 4v14H6zM14 3v5h5M9 12h6M9 16h6',
            'key' => 'M21 2 11 12M7.5 14.5a5 5 0 1 1 3-3L21 2l2 2-3 3 2 2-3 3-2-2-3 3a5 5 0 0 1-6.5 1.5Z',
            'connect' => 'M10 13a5 5 0 0 0 7.1 0l3-3A5 5 0 0 0 13 2.9l-1.7 1.7M14 11a5 5 0 0 0-7.1 0l-3 3A5 5 0 0 0 11 21.1l1.7-1.7',
            'shield' => 'M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11ZM9 12l2 2 4-4',
            'activity' => 'M3 12h4l3-8 4 16 3-8h4',
            'settings' => 'M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8ZM19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1-1.7 2.9-.2-.1a1.7 1.7 0 0 0-1.9.3l-.1.1h-3.4l-.1-.2a1.7 1.7 0 0 0-1.6-1.1h-.2l-2.9-1.7.1-.2a1.7 1.7 0 0 0-.3-1.9l-.1-.1v-3.4l.2-.1a1.7 1.7 0 0 0 1.1-1.6v-.2l1.7-2.9.2.1a1.7 1.7 0 0 0 1.9-.3l.1-.1h3.4l.1.2a1.7 1.7 0 0 0 1.6 1.1h.2l2.9 1.7-.1.2a1.7 1.7 0 0 0 .3 1.9l.1.1V15Z',
            'user' => 'M20 21a8 8 0 0 0-16 0M12 13a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z',
        ];
        $path = $paths[$icon] ?? $paths['files'];
        return '<a class="nav-link" href="' . self::e($href) . '" title="' . self::e($label) . '"><span class="nav-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="' . $path . '"></path></svg></span><span class="nav-label">' . self::e($label) . '</span></a>';
    }

    private static function sessionCsrf(): string
    {
        return (string) ($_SESSION['csrf'] ?? '');
    }

    private static function consumeFlash(): string
    {
        $flash = $_SESSION['flash'] ?? null;
        unset($_SESSION['flash']);
        return $flash ? '<div class="flash" role="status">' . self::e((string) $flash) . '</div>' : '';
    }

    private static function e(string $s): string
    {
        return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    private static function js(string $value): string
    {
        return json_encode($value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_SLASHES) ?: '""';
    }

    private static function humanBytes(int $bytes): string
    {
        $units = ['B', 'KiB', 'MiB', 'GiB', 'TiB'];
        $i = 0;
        $n = (float) $bytes;
        while ($n >= 1024 && $i < count($units) - 1) {
            $n /= 1024;
            $i++;
        }

        return sprintf('%.1f %s', $n, $units[$i]);
    }
}
