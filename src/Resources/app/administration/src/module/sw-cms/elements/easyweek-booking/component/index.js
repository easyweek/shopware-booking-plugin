import template from './easyweek-booking-cms-el.html.twig';
import './easyweek-booking-cms-el.scss';

Shopware.Component.register('easyweek-booking-cms-el', {
    template,

    mixins: [Shopware.Mixin.getByName('cms-element')],

    computed: {
        isButton() {
            return this.element.config.type.value === 'button';
        },

        hasOwnLink() {
            return (
                typeof this.element.config.url.value === 'string' &&
                this.element.config.url.value.trim() !== ''
            );
        },

        typeLabel() {
            return this.$t(
                `easyweek-booking.cms.config.type.${this.element.config.type.value}`
            );
        },
    },

    created() {
        this.initElementConfig('easyweek-booking');
    },
});
