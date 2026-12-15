<style>
.rad-admin-directory { display: grid; gap: var(--uif-space-4); }
.rad-admin-directory [hidden] { display: none; }
.rad-directory-search, .rad-directory-section, .rad-directory-empty {
    min-inline-size: 0;
    padding: clamp(.875rem, 2vw, 1.25rem);
    border-radius: var(--uif-radius-xl);
    background: var(--uif-surface-elevated);
    box-shadow: none;
}
.rad-directory-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: .5rem;
}
.rad-directory-actions input { flex: 1 1 16rem; min-inline-size: 0; }
.rad-directory-count { margin: .375rem 0; }
.rad-directory-index {
    display: flex;
    flex-wrap: wrap;
    gap: .25rem 1rem;
    padding-block-start: .5rem;
    border-block-start: 1px solid var(--uif-border);
}
.rad-directory-index a {
    display: inline-flex;
    min-block-size: 1.75rem;
    align-items: center;
    font-size: var(--uif-text-sm);
    text-underline-offset: .15em;
}
.rad-directory-section { scroll-margin-block-start: .5rem; }
.rad-directory-section h2 { margin: 0 0 .5rem; font-size: var(--uif-text-lg); }
.rad-directory-links {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 17rem), 1fr));
    gap: .5rem;
    margin: 0;
}
.rad-directory-card {
    position: relative;
    min-inline-size: 0;
    display: grid;
    grid-template-columns: auto minmax(0, 1fr) auto;
    align-items: center;
    gap: .625rem;
    min-block-size: 3.75rem;
    padding: .625rem;
    border: 1px solid var(--uif-border);
    border-radius: var(--uif-radius-lg);
    color: var(--uif-text);
    text-decoration: none;
    overflow-wrap: anywhere;
}
.rad-directory-card:hover { background: var(--uif-surface-muted); }
.rad-directory-link {
    color: var(--uif-text);
    font-weight: 650;
    text-decoration: none;
}
.rad-directory-link::after { position: absolute; inset: 0; content: ""; }
.rad-directory-card:has(.rad-directory-link:focus-visible),
.rad-directory-index a:focus-visible {
    outline: 2px solid var(--uif-color-primary);
    outline-offset: 2px;
}
.rad-directory-description { margin: 0; color: var(--uif-text-muted); font-size: var(--uif-text-sm); }
.rad-directory-description { line-height: 1.35; }
.rad-directory-icon {
    display: grid;
    place-items: center;
    inline-size: 2.125rem;
    block-size: 2.125rem;
    border-radius: var(--uif-radius-lg);
    background: var(--uif-surface-muted);
    color: var(--uif-color-primary);
}
.rad-directory-arrow { color: var(--uif-text-muted); }
.rad-directory-empty p { margin: 0; }
@media (pointer: coarse) {
    .rad-directory-index a, .rad-directory-actions .uif-btn { min-block-size: 2.75rem; }
}
@media (forced-colors: active) {
    .rad-directory-card:has(.rad-directory-link:focus-visible), .rad-directory-index a:focus-visible { outline-color: Highlight; }
}
</style>
