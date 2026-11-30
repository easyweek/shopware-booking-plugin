import './component';
import './preview';

Shopware.Service('cmsService').registerCmsBlock({
    name: 'easyweek-booking',
    label: 'easyweek-booking.cms.label',
    category: 'form',
    component: 'easyweek-booking-cms-block',
    previewComponent: 'easyweek-booking-cms-block-preview',
    defaultConfig: {
        marginBottom: '20px',
        marginTop: '20px',
        marginLeft: '20px',
        marginRight: '20px',
        sizingMode: 'boxed',
    },
    slots: {
        content: 'easyweek-booking',
    },
});
