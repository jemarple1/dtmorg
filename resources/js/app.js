import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('commitmentForm', (config) => ({
    amounts: [100, 1000, 10000, 100000, 1000000],
    timeframes: [7, 14, 21, 30, 49, 90, 180, 365],
    amountIndex: Number(config.amountIndex ?? 2),
    timeframeIndex: Number(config.timeframeIndex ?? 3),
    startsOn: config.startsOn ?? '',
    timezone: config.timezone ?? 'America/New_York',
    init() {
        const detected = Intl.DateTimeFormat().resolvedOptions().timeZone;
        if (detected) {
            this.timezone = detected;
        }
    },
    get amountPreset() {
        return String(this.amounts[this.amountIndex] ?? 10000);
    },
    get timeframe() {
        return String(this.timeframes[this.timeframeIndex] ?? 30);
    },
    get target() {
        return Number(this.amountPreset) || 0;
    },
    get days() {
        return Number(this.timeframe) || 0;
    },
    get dailyTarget() {
        if (!this.target || !this.days) {
            return 0;
        }

        return Math.ceil(this.target / this.days);
    },
    formatAmount(value) {
        return Number(value).toLocaleString();
    },
    timeframeLabel() {
        const days = this.days;
        if (days === 90) {
            return '3 months';
        }
        if (days === 180) {
            return '6 months';
        }
        if (days === 365) {
            return '1 year';
        }

        return days + ' days';
    },
}));

Alpine.data('prayerRequestForm', (config) => ({
    subjectType: config.subjectType ?? '',
    subjectName: config.subjectName ?? '',
    need: config.need ?? '',
    intentionPhrase: config.intentionPhrase ?? '',
    hasDied: Boolean(config.hasDied),
    passedOn: config.passedOn ?? '',
    anonymous: Boolean(config.anonymous),
    mantraId: config.mantraId ?? '',
    customIds: config.customIds ?? [],
    get namePrompt() {
        return {
            person: 'Name of the person',
            place: 'Name of the place',
            group: 'Name of the group or organization',
            other: 'Who or what is this for',
        }[this.subjectType] ?? 'Who or what is this for';
    },
    get showsLocation() {
        return this.subjectType === 'group'
            || this.subjectType === 'other'
            || (this.subjectType === 'person' && this.hasDied);
    },
    get preview() {
        const parts = [this.subjectName, this.need];

        if (this.subjectType === 'person' && this.hasDied && this.passedOn) {
            const date = new Date(this.passedOn + 'T00:00:00');
            parts.push('died ' + date.toLocaleDateString('en-US', {
                month: 'long',
                day: 'numeric',
                year: 'numeric',
            }));
        }

        parts.push(this.intentionPhrase);

        return parts.filter(Boolean).join(', ');
    },
}));

Alpine.start();
