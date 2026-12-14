<div class="d-flex flex-column gap-6">
    <section aria-label="General activity">
        <livewire:activity-log.table kind="general" lazy :key="'general-activity'" />
    </section>
    <section aria-label="Authentication and authorization activity">
        <livewire:activity-log.table kind="security" lazy :key="'security-activity'" />
    </section>
</div>
