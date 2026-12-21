// Dependency-free event checks; browser checks cover Bootstrap rendering and layout.
function runRoleBadgeLifecycleTests(source) {
    const results = [];
    const expect = (condition, message) => {
        if (!condition) throw new Error(message);
    };
    function fixture() {
        const listeners = new Map();
        const badge = { closest: () => badge, contains: node => node === badge };
        const outside = { closest: () => null };
        const tooltip = { shows: 0, hides: 0, show() { this.shows++; }, hide() { this.hides++; } };
        const document = {
            activeElement: outside,
            addEventListener(name, callback) {
                if (!listeners.has(name)) listeners.set(name, []);
                listeners.get(name).push(callback);
            },
        };
        const window = { bootstrap: { Tooltip: { getInstance: () => tooltip, getOrCreateInstance: () => tooltip } } };
        new Function('document', 'window', source)(document, window);
        return {
            badge, outside, tooltip,
            emit(name, values = {}) {
                const event = { target: badge, pointerType: 'mouse', relatedTarget: outside,
                    preventDefault() { this.prevented = true; },
                    stopPropagation() { this.stopped = true; },
                    stopImmediatePropagation() { this.stopped = true; }, ...values };
                if (name === 'focusin') document.activeElement = event.target;
                if (name === 'focusout') document.activeElement = outside;
                for (const callback of listeners.get(name) || []) callback(event);
                return event;
            },
        };
    }
    function test(name, callback) {
        callback();
        results.push(name);
    }
    test('Hover, focus, and click on the same badge show only once', () => {
        const f = fixture();
        f.emit('pointerover'); f.emit('focusin'); f.emit('click');
        expect(f.tooltip.shows === 1, 'Repeated show calls can hide an animating Bootstrap tooltip');
        f.emit('pointerout');
        expect(f.tooltip.hides === 0, 'Pinned details disappeared when the pointer left');
        f.emit('click');
        expect(f.tooltip.hides === 1, 'Second click did not dismiss details');
    });
    test('Hover leaves and focus moves dismiss details', () => {
        const f = fixture();
        f.emit('pointerover'); f.emit('pointerout');
        expect(f.tooltip.hides === 1, 'Hover details remained after leaving');
        f.emit('focusin'); f.emit('focusout');
        expect(f.tooltip.shows === 2 && f.tooltip.hides === 2, 'Focus details did not follow keyboard focus');
    });
    test('Touch opens on activation and outside input dismisses', () => {
        const f = fixture();
        f.emit('pointerover', { pointerType: 'touch' });
        expect(f.tooltip.shows === 0, 'Touch hover opened details before activation');
        f.emit('focusin'); f.emit('click');
        expect(f.tooltip.shows === 1, 'Touch activation did not show details');
        f.emit('pointerout', { pointerType: 'touch' });
        expect(f.tooltip.hides === 0, 'Touch pointerout dismissed pinned details');
        f.emit('pointerdown', { target: f.outside });
        expect(f.tooltip.hides === 1, 'Outside input did not dismiss details');
    });
    test('Escape dismisses details before the menu handles Escape', () => {
        const f = fixture();
        f.emit('focusin');
        const event = f.emit('keydown', { key: 'Escape' });
        expect(event.prevented && event.stopped && f.tooltip.hides === 1, 'Escape reached the menu before dismissing details');
        expect(!f.emit('keydown', { key: 'Escape' }).stopped, 'Escape was consumed with no details open');
    });
    test('Navigation clears old details and permits activation on the next page', () => {
        const f = fixture();
        f.emit('click'); f.emit('livewire:navigating'); f.emit('click');
        expect(f.tooltip.hides === 1 && f.tooltip.shows === 2, 'Navigation retained the previous badge state');
    });
    return results;
}
