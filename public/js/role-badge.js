const selector = '[data-role-badge]';
let activeBadge = null;
let pinned = false;

function hideRoleDetails() {
    if (activeBadge) window.bootstrap?.Tooltip.getInstance(activeBadge)?.hide();
    activeBadge = null;
    pinned = false;
}

function showRoleDetails(badge) {
    if (activeBadge === badge) return;
    hideRoleDetails();
    const tooltip = window.bootstrap?.Tooltip.getOrCreateInstance(badge, { trigger: 'manual', html: false });
    if (!tooltip) return;
    activeBadge = badge;
    tooltip.show();
}

document.addEventListener('pointerover', event => {
    if (event.pointerType === 'touch') return;
    const badge = event.target.closest(selector);
    if (badge && !badge.contains(event.relatedTarget)) showRoleDetails(badge);
});

document.addEventListener('pointerout', event => {
    if (event.pointerType === 'touch') return;
    const badge = event.target.closest(selector);
    if (badge && !badge.contains(event.relatedTarget) && !pinned && document.activeElement !== badge) {
        hideRoleDetails();
    }
});

document.addEventListener('focusin', event => {
    const badge = event.target.closest(selector);
    if (badge) showRoleDetails(badge);
});

document.addEventListener('focusout', event => {
    if (event.target.closest(selector)) hideRoleDetails();
});

document.addEventListener('click', event => {
    const badge = event.target.closest(selector);
    if (!badge) return;
    event.stopPropagation();
    if (activeBadge === badge && pinned) {
        hideRoleDetails();
    } else {
        showRoleDetails(badge);
        pinned = true;
    }
});

document.addEventListener('pointerdown', event => {
    if (!event.target.closest(selector)) hideRoleDetails();
});

document.addEventListener('keydown', event => {
    if (event.key !== 'Escape' || !activeBadge) return;
    event.preventDefault();
    event.stopImmediatePropagation();
    hideRoleDetails();
}, true);

document.addEventListener('livewire:navigating', hideRoleDetails);
