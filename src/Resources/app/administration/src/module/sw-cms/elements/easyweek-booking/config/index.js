import template from './easyweek-booking-cms-el-config.html.twig';
import './easyweek-booking-cms-el-config.scss';

const TYPES = ['embed', 'page', 'button'];
const PIXELS = /^[1-9]\d*$/;

Shopware.Component.register('easyweek-booking-cms-el-config', {
    template,

    mixins: [Shopware.Mixin.getByName('cms-element')],

    emits: ['element-update'],

    computed: {
        typeOptions() {
            return TYPES.map((type, index) => ({
                id: index + 1,
                value: type,
                label: this.$t(`easyweek-booking.cms.config.type.${type}`),
            }));
        },

        isEmbed() {
            return this.element.config.type.value === 'embed';
        },

        isButton() {
            return this.element.config.type.value === 'button';
        },

        widthError() {
            return this.pixelsError('width');
        },

        heightError() {
            return this.pixelsError('height');
        },
    },

    created() {
        this.initElementConfig('easyweek-booking');
    },

    methods: {
        setOption(name, value) {
            this.element.config[name].value = value;
            this.$emit('element-update', this.element);
        },

        setType(value) {
            // The select can be cleared, the element cannot be without a type.
            if (TYPES.includes(value)) {
                this.setOption('type', value);
            }
        },

        setPixels(name, value) {
            const text = String(value).trim();

            this.setOption(name, PIXELS.test(text) ? Number(text) : text);
        },

        pixelsError(name) {
            if (PIXELS.test(String(this.element.config[name].value))) {
                return null;
            }

            return {
                detail: this.$t('easyweek-booking.cms.config.error.pixels'),
            };
        },
    },
});
