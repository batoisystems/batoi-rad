<style>
.rad-notifications { display: grid; gap: var(--uif-space-4); }
.rad-notif-panel {
    min-inline-size: 0;
    padding: clamp(.875rem, 2vw, 1.25rem);
    border-radius: var(--uif-radius-xl);
    background: var(--uif-surface-elevated);
    box-shadow: none;
}
.rad-notif-heading {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: start;
    gap: .5rem;
}
.rad-notif-heading h2 { margin: 0; font-size: var(--uif-text-lg); line-height: 1.35; }
.rad-notif-muted { margin: 0; color: var(--uif-text-muted); font-size: var(--uif-text-sm); }
.rad-notif-controls,
.rad-notif-scopes,
.rad-notif-badges,
.rad-notif-pagination {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: .5rem;
}
.rad-notif-scopes { margin-block: .75rem; }
.rad-notif-scopes [aria-current="page"] {
    border-color: currentColor;
    color: var(--uif-color-primary);
    font-weight: 700;
}
.rad-notif-filter-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 12rem), 1fr));
    gap: .5rem 1rem;
}
.rad-notif-filter-grid > * { min-inline-size: 0; }
.rad-notif-advanced { margin-block: .5rem .75rem; }
.rad-notif-advanced summary {
    inline-size: fit-content;
    padding-block: .375rem;
    color: var(--uif-color-primary);
    cursor: pointer;
}
.rad-notif-advanced[open] summary { margin-block-end: .5rem; }
.rad-notif-results > * + * { margin-block-start: .75rem; }
.rad-notif-toolbar {
    min-block-size: 2.75rem;
    padding-block: .375rem;
    border-block: 1px solid var(--uif-border);
}
.rad-notif-choice {
    display: inline-flex;
    align-items: center;
    gap: .375rem;
    padding-inline-end: .25rem;
    font-size: var(--uif-text-sm);
}
.rad-notif-choice[hidden] { display: none; }
.rad-notif-shared { padding-block: .625rem; }
.rad-notif-list { margin: 0; }
.rad-notif-item {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: start;
    gap: .625rem 1rem;
    padding-block: .75rem;
}
.rad-notif-item + .rad-notif-item { border-block-start: 1px solid var(--uif-border); }
.rad-notif-message {
    display: grid;
    grid-template-columns: 1.125rem minmax(0, 1fr);
    align-items: start;
    gap: .625rem;
}
.rad-notif-message input { margin-block-start: .3rem; }
.rad-notif-text { margin: 0; overflow-wrap: anywhere; }
.rad-notif-item[data-unread] .rad-notif-text { font-weight: 650; }
.rad-notif-meta {
    display: flex;
    flex-wrap: wrap;
    gap: .125rem .625rem;
    overflow-wrap: anywhere;
}
.rad-notif-meta span + *,
.rad-notif-meta time { border-inline-start: 1px solid var(--uif-border); padding-inline-start: .5rem; }
.rad-notif-row-end {
    display: flex;
    flex-wrap: wrap;
    align-items: start;
    justify-content: end;
    gap: .5rem 1rem;
}
.rad-notif-row-end .uif-badge { white-space: nowrap; }
.rad-notif-empty { padding-block: 1.125rem; color: var(--uif-text-muted); text-align: center; }
.rad-notif-empty p { margin-block: .375rem; }
.rad-notif-pagination { padding-block-start: .75rem; border-block-start: 1px solid var(--uif-border); }
@media (max-width: 1150px) {
    .rad-notif-item { grid-template-columns: minmax(0, 1fr); }
    .rad-notif-row-end { justify-content: start; padding-inline-start: 1.75rem; }
}
@media (pointer: coarse) {
    .rad-notif-controls .uif-btn, .rad-notif-choice, .rad-notif-pagination .uif-btn { min-block-size: 2.75rem; }
}
@media (forced-colors: active) {
    .rad-notif-scopes [aria-current="page"] { outline: 1px solid Highlight; }
}
</style>
