(()=>{var t=`{% block easyweek_booking_cms_el %}
<div class="easyweek-booking-cms-el">
    {% block easyweek_booking_cms_el_button %}
    <span
        v-if="isButton"
        class="easyweek-booking-cms-el__button"
    >
        {{ element.config.text.value }}
    </span>
    {% endblock %}

    {% block easyweek_booking_cms_el_form %}
    <div
        v-else
        class="easyweek-booking-cms-el__form"
    >
        <svg
            class="easyweek-booking-cms-el__icon"
            viewBox="0 0 24 24"
            aria-hidden="true"
        >
            <path d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Zm13 8H4v9a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-9ZM8 13a1 1 0 1 1 0 2 1 1 0 0 1 0-2Zm4 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2Zm4 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2Z" />
        </svg>
        <strong class="easyweek-booking-cms-el__label">{{ $t('easyweek-booking.cms.label') }}</strong>
        <span class="easyweek-booking-cms-el__type">{{ typeLabel }}</span>
    </div>
    {% endblock %}

    {% block easyweek_booking_cms_el_link %}
    <p
        v-if="hasOwnLink"
        class="easyweek-booking-cms-el__link"
    >
        {{ element.config.url.value }}
    </p>
    <p
        v-else
        class="easyweek-booking-cms-el__notice"
    >
        {{ $t('easyweek-booking.cms.notice') }}
    </p>
    {% endblock %}
</div>
{% endblock %}
`;Shopware.Component.register("easyweek-booking-cms-el",{template:t,mixins:[Shopware.Mixin.getByName("cms-element")],computed:{isButton(){return this.element.config.type.value==="button"},hasOwnLink(){return typeof this.element.config.url.value=="string"&&this.element.config.url.value.trim()!==""},typeLabel(){return this.$t(`easyweek-booking.cms.config.type.${this.element.config.type.value}`)}},created(){this.initElementConfig("easyweek-booking")}});var s=`{% block easyweek_booking_cms_el_config %}
<div class="easyweek-booking-cms-el-config">
    {% block easyweek_booking_cms_el_config_type %}
    <mt-select
        class="easyweek-booking-cms-el-config__field"
        :model-value="element.config.type.value"
        :label="$t('easyweek-booking.cms.config.type.label')"
        :options="typeOptions"
        :help-text="isButton ? $t('easyweek-booking.cms.config.type.buttonHelp') : null"
        :hide-clearable-button="true"
        @update:model-value="setType"
    />
    {% endblock %}

    {% block easyweek_booking_cms_el_config_url %}
    <mt-text-field
        class="easyweek-booking-cms-el-config__field"
        :model-value="element.config.url.value"
        :label="$t('easyweek-booking.cms.config.url.label')"
        :placeholder="$t('easyweek-booking.cms.config.url.placeholder')"
        :help-text="$t('easyweek-booking.cms.config.url.helpText')"
        @update:model-value="setOption('url', $event)"
    />
    {% endblock %}

    {% block easyweek_booking_cms_el_config_size %}
    <div
        v-if="isEmbed"
        class="easyweek-booking-cms-el-config__size"
    >
        <mt-text-field
            class="easyweek-booking-cms-el-config__field"
            :model-value="String(element.config.width.value)"
            :label="$t('easyweek-booking.cms.config.width.label')"
            :error="widthError"
            @update:model-value="setPixels('width', $event)"
        />
        <mt-text-field
            class="easyweek-booking-cms-el-config__field"
            :model-value="String(element.config.height.value)"
            :label="$t('easyweek-booking.cms.config.height.label')"
            :error="heightError"
            @update:model-value="setPixels('height', $event)"
        />
    </div>
    {% endblock %}

    {% block easyweek_booking_cms_el_config_text %}
    <mt-text-field
        v-if="isButton"
        class="easyweek-booking-cms-el-config__field"
        :model-value="element.config.text.value"
        :label="$t('easyweek-booking.cms.config.text.label')"
        :help-text="$t('easyweek-booking.cms.config.text.helpText')"
        @update:model-value="setOption('text', $event)"
    />
    {% endblock %}

    {% block easyweek_booking_cms_el_config_title %}
    <mt-text-field
        v-else
        class="easyweek-booking-cms-el-config__field"
        :model-value="element.config.title.value"
        :label="$t('easyweek-booking.cms.config.title.label')"
        :help-text="$t('easyweek-booking.cms.config.title.helpText')"
        @update:model-value="setOption('title', $event)"
    />
    {% endblock %}
</div>
{% endblock %}
`;var l=["embed","page","button"],n=/^[1-9]\d*$/;Shopware.Component.register("easyweek-booking-cms-el-config",{template:s,mixins:[Shopware.Mixin.getByName("cms-element")],emits:["element-update"],computed:{typeOptions(){return l.map((e,o)=>({id:o+1,value:e,label:this.$t(`easyweek-booking.cms.config.type.${e}`)}))},isEmbed(){return this.element.config.type.value==="embed"},isButton(){return this.element.config.type.value==="button"},widthError(){return this.pixelsError("width")},heightError(){return this.pixelsError("height")}},created(){this.initElementConfig("easyweek-booking")},methods:{setOption(e,o){this.element.config[e].value=o,this.$emit("element-update",this.element)},setType(e){l.includes(e)&&this.setOption("type",e)},setPixels(e,o){let i=String(o).trim();this.setOption(e,n.test(i)?Number(i):i)},pixelsError(e){return n.test(String(this.element.config[e].value))?null:{detail:this.$t("easyweek-booking.cms.config.error.pixels")}}}});var a=`{% block easyweek_booking_cms_el_preview %}
<div class="easyweek-booking-cms-el-preview">
    <svg
        class="easyweek-booking-cms-el-preview__icon"
        viewBox="0 0 24 24"
        aria-hidden="true"
    >
        <path d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Zm13 8H4v9a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-9ZM8 13a1 1 0 1 1 0 2 1 1 0 0 1 0-2Zm4 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2Zm4 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2Z" />
    </svg>
    <span class="easyweek-booking-cms-el-preview__label">{{ $t('easyweek-booking.cms.label') }}</span>
</div>
{% endblock %}
`;Shopware.Component.register("easyweek-booking-cms-el-preview",{template:a});Shopware.Service("cmsService").registerCmsElement({name:"easyweek-booking",label:"easyweek-booking.cms.label",component:"easyweek-booking-cms-el",configComponent:"easyweek-booking-cms-el-config",previewComponent:"easyweek-booking-cms-el-preview",defaultConfig:{type:{source:"static",value:"embed"},url:{source:"static",value:""},width:{source:"static",value:550},height:{source:"static",value:600},text:{source:"static",value:"Book now"},title:{source:"static",value:"Online booking"}}});var c=`{% block easyweek_booking_cms_block %}
<div class="easyweek-booking-cms-block">
    <slot name="content"></slot>
</div>
{% endblock %}
`;Shopware.Component.register("easyweek-booking-cms-block",{template:c});var k=`{% block easyweek_booking_cms_block_preview %}
<div class="easyweek-booking-cms-block-preview">
    <svg
        class="easyweek-booking-cms-block-preview__icon"
        viewBox="0 0 24 24"
        aria-hidden="true"
    >
        <path d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Zm13 8H4v9a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-9ZM8 13a1 1 0 1 1 0 2 1 1 0 0 1 0-2Zm4 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2Zm4 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2Z" />
    </svg>
    <div class="easyweek-booking-cms-block-preview__lines">
        <span></span>
        <span></span>
        <span></span>
    </div>
</div>
{% endblock %}
`;Shopware.Component.register("easyweek-booking-cms-block-preview",{template:k});Shopware.Service("cmsService").registerCmsBlock({name:"easyweek-booking",label:"easyweek-booking.cms.label",category:"form",component:"easyweek-booking-cms-block",previewComponent:"easyweek-booking-cms-block-preview",defaultConfig:{marginBottom:"20px",marginTop:"20px",marginLeft:"20px",marginRight:"20px",sizingMode:"boxed"},slots:{content:"easyweek-booking"}});})();
