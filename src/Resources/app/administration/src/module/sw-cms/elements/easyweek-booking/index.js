import './component';
import './config';
import './preview';

Shopware.Service('cmsService').registerCmsElement({
    name: 'easyweek-booking',
    label: 'easyweek-booking.cms.label',
    component: 'easyweek-booking-cms-el',
    configComponent: 'easyweek-booking-cms-el-config',
    previewComponent: 'easyweek-booking-cms-el-preview',
    defaultConfig: {
        type: {
            source: 'static',
            value: 'embed',
        },
        url: {
            source: 'static',
            value: '',
        },
        width: {
            source: 'static',
            value: 550,
        },
        height: {
            source: 'static',
            value: 600,
        },
        text: {
            source: 'static',
            value: 'Book now',
        },
        title: {
            source: 'static',
            value: 'Online booking',
        },
    },
});
