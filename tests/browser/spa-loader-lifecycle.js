// Dependency-free lifecycle checks. A DOM double verifies timing and cleanup,
// not browser rendering, CSS interpolation, or Livewire's own implementation.
function runSpaLoaderLifecycleTests(source) {
    const results = [];
    const expect = (condition, message) => {
        if (!condition) throw new Error(message);
    };

    function fixture(reducedMotion = false) {
        const events = () => {
            const listeners = new Map();
            return {
                addEventListener(name, callback) {
                    if (!listeners.has(name)) listeners.set(name, new Set());
                    listeners.get(name).add(callback);
                },
                removeEventListener(name, callback) { listeners.get(name)?.delete(callback); },
                emit(name, detail = {}) {
                    const event = { target: this, defaultPrevented: false, ...detail };
                    for (const callback of [...(listeners.get(name) || [])]) callback(event);
                },
            };
        };
        const element = () => {
            const classes = new Set();
            const attributes = new Map();
            return {
                ...events(), inert: false, isConnected: true,
                classList: {
                    add: (...names) => names.forEach(name => classes.add(name)),
                    remove: (...names) => names.forEach(name => classes.delete(name)),
                    contains: name => classes.has(name),
                    replace(oldName, newName) {
                        if (!classes.delete(oldName)) return false;
                        classes.add(newName);
                        return true;
                    },
                },
                setAttribute: (name, value) => attributes.set(name, value),
                getAttribute: name => attributes.get(name) ?? null,
                removeAttribute: name => attributes.delete(name),
            };
        };
        function page() {
            const content = element();
            const container = element();
            const loader = { hidden: true, style: { setProperty() {}, removeProperty() {} } };
            loader.parentElement = content;
            content.querySelector = selector => selector.includes('container-xxl') ? container : loader;
            content.getBoundingClientRect = () => ({ left: 140 });
            return { content, container, loader };
        }
        let current = page();
        let progress = false;
        let clock = 0;
        let nextTimer = 0;
        const timers = new Map();
        const microtasks = [];
        const observers = new Set();
        const document = {
            ...events(), documentElement: { clientWidth: 1400 },
            querySelector: () => current.loader,
            getElementById: id => id === 'nprogress' && progress ? {} : null,
        };
        const window = { ...events(), matchMedia: () => ({ matches: reducedMotion }) };
        const flush = () => { while (microtasks.length) microtasks.shift()(); };
        const tick = milliseconds => {
            const until = clock + milliseconds;
            while (true) {
                const due = [...timers].filter(([, timer]) => timer.at <= until)
                    .sort((a, b) => a[1].at - b[1].at)[0];
                if (!due) break;
                const [id, timer] = due;
                timers.delete(id);
                clock = timer.at;
                timer.callback();
                flush();
            }
            clock = until;
            flush();
        };
        class Observer {
            constructor(callback) { this.callback = callback; }
            observe() { observers.add(this); }
            disconnect() { observers.delete(this); }
        }
        new Function('document', 'window', 'setTimeout', 'clearTimeout', 'queueMicrotask',
            'MutationObserver', 'ResizeObserver', source)(document, window,
            (callback, delay) => { const id = ++nextTimer; timers.set(id, { callback, at: clock + delay }); return id; },
            id => timers.delete(id), callback => microtasks.push(callback), Observer, Observer);
        return {
            document, window, flush, tick,
            get current() { return current; },
            get pendingTimers() { return timers.size; },
            get activeObservers() { return observers.size; },
            navigate(prevented = false) {
                document.emit('livewire:navigate', { defaultPrevented: prevented });
            },
            swap() {
                const callbacks = [];
                const old = current;
                document.emit('livewire:navigating', { detail: { onSwap: callback => callbacks.push(callback) } });
                expect(!old.content.classList.contains('spa-content-loading'), 'History captured loading state');
                expect(!old.container.classList.contains('spa-content-revealing'), 'History captured entry state');
                old.container.isConnected = false;
                current = page();
                callbacks.forEach(callback => callback());
                return old;
            },
            finish() { document.emit('livewire:navigated'); flush(); },
            progress(value) {
                progress = value;
                [...observers].forEach(observer => observer.callback());
            },
        };
    }
    function test(name, callback) {
        callback();
        results.push(name);
    }

    test('Initial document load does not animate content', () => {
        const f = fixture();
        f.finish();
        expect(!f.current.container.classList.contains('spa-content-revealing'), 'Initial load animated');
        expect(f.pendingTimers === 0, 'Initial load scheduled a timer');
    });
    test('Cached synchronous navigation swaps immediately and cancels a stale loader', () => {
        const f = fixture();
        f.navigate();
        f.swap();
        expect(f.current.container.classList.contains('spa-content-entering'), 'Incoming content not staged');
        f.finish();
        expect(f.current.container.classList.contains('spa-content-revealing'), 'Incoming fade not started');
        f.tick(1000);
        expect(f.current.loader.hidden && f.pendingTimers === 0, 'Cached navigation left a loader or timer');
    });
    test('Slow navigation disables outgoing interaction and restores it before caching', () => {
        const f = fixture();
        const old = f.current;
        old.content.setAttribute('aria-busy', 'false');
        f.navigate(); f.flush(); f.tick(179);
        expect(old.loader.hidden && !old.container.inert, 'Loader appeared too soon');
        f.progress(true);
        f.tick(1);
        expect(!old.loader.hidden && old.container.inert, 'Outgoing content remained interactive');
        expect(old.content.getAttribute('aria-busy') === 'true', 'Busy state missing');
        f.swap();
        expect(!old.container.inert && old.content.getAttribute('aria-busy') === 'false', 'Outgoing state not restored');
        expect(f.activeObservers === 0, 'Departing observers survived');
    });
    test('Page initialization precedes entry and child animation events cannot end it', () => {
        const f = fixture();
        let initialized = false;
        f.document.addEventListener('livewire:navigated', () => {
            expect(f.current.container.classList.contains('spa-content-entering'), 'Entry started before initialization');
            initialized = true;
        });
        f.navigate(); f.flush(); f.swap(); f.finish();
        expect(initialized && f.current.container.classList.contains('spa-content-revealing'), 'Entry did not follow initialization');
        f.current.container.emit('animationend', { target: {}, animationName: 'spa-content-in' });
        expect(f.current.container.classList.contains('spa-content-revealing'), 'Child event cleared page animation');
        f.current.container.emit('animationend', { animationName: 'spa-content-in' });
        expect(!f.current.container.classList.contains('spa-content-revealing') && f.pendingTimers === 0, 'Entry did not clean up');
    });
    test('Missing animation and navigation completion events cannot leave content hidden', () => {
        const f = fixture();
        f.navigate(); f.flush(); f.swap(); f.tick(1000);
        expect(!f.current.container.classList.contains('spa-content-entering'), 'Missing completion left content hidden');
        f.navigate(); f.flush(); f.swap(); f.finish(); f.tick(250);
        expect(!f.current.container.classList.contains('spa-content-revealing'), 'Missing animation event left a stacking context');
    });
    test('Failed requests restore the page and its original interaction state', () => {
        const f = fixture();
        f.current.container.inert = true;
        f.navigate(); f.flush(); f.progress(true); f.tick(180); f.progress(false);
        expect(f.current.loader.hidden && !f.current.content.classList.contains('spa-content-loading'), 'Failure left loading state');
        expect(f.current.container.inert, 'Failure changed original inert state');
        expect(f.current.content.getAttribute('aria-busy') === null && f.activeObservers === 0, 'Failure leaked state');
    });
    test('Canceled navigation leaves current content visible', () => {
        const f = fixture();
        f.navigate(true); f.flush(); f.tick(1000);
        expect(f.current.loader.hidden && !f.current.container.inert && f.pendingTimers === 0, 'Canceled visit changed page');
    });
    test('A request that fails before the progress bar appears never hides content', () => {
        const f = fixture();
        f.navigate(); f.flush(); f.tick(1000);
        expect(f.current.loader.hidden && !f.current.container.inert, 'Early failure left a loader');
        expect(f.activeObservers === 0 && f.pendingTimers === 0, 'Early failure leaked callbacks');
    });
    test('Repeated interrupted navigation leaves only the current entry active', () => {
        const f = fixture();
        for (let i = 0; i < 12; i++) {
            f.navigate(); f.flush(); f.progress(true); f.tick(180); f.swap(); f.finish();
        }
        f.tick(1000);
        expect(f.current.loader.hidden && !f.current.container.classList.contains('spa-content-revealing'), 'Repeated visits left stale state');
        expect(f.pendingTimers === 0 && f.activeObservers === 0, 'Repeated visits leaked callbacks');
    });
    test('Reduced motion shows the destination immediately', () => {
        const f = fixture(true);
        f.navigate(); f.flush(); f.swap(); f.finish();
        expect(!f.current.container.classList.contains('spa-content-entering'), 'Reduced motion hid destination');
        expect(!f.current.container.classList.contains('spa-content-revealing') && f.pendingTimers === 0, 'Reduced motion animated');
    });
    test('Page restoration clears transient loading and entry state', () => {
        const f = fixture();
        f.navigate(); f.flush(); f.progress(true); f.tick(180);
        f.window.emit('pageshow');
        expect(f.current.loader.hidden && !f.current.container.inert, 'Restoration left loading state');
        f.navigate(); f.flush(); f.swap(); f.finish();
        f.window.emit('pageshow'); f.tick(1000);
        expect(!f.current.container.classList.contains('spa-content-revealing') && f.pendingTimers === 0, 'Restoration left entry state');
    });
    test('Ordinary component updates never trigger page transitions', () => {
        const f = fixture();
        f.document.emit('morph.updated'); f.document.emit('morphed'); f.tick(1000);
        expect(f.current.loader.hidden && !f.current.container.classList.contains('spa-content-revealing'), 'Component update animated page');
        expect(f.pendingTimers === 0, 'Component update scheduled page work');
    });
    return results;
}
