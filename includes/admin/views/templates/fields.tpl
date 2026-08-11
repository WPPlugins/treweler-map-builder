{if 'divider' === $field.type}
    <div class="w-100" {$field.style}></div>
{elseif 'hidden' === $field.type}
    <input type="hidden" id="{$field.id}" name="{$field.name}" class="{$field.class}" value="{$field.value}">
{else}
    <div class="{$field.group_class}" {' '|implode:$field.group_atts}>

        {if 'select' === $field.type}
            {if !empty($field.label_inline)}
                <label for="{$field.id}">{$field.label_inline}</label>
            {/if}
            {if in_array('multiple', $field.atts)}
                {assign var="attsString" value=""}
                {foreach from=$field.atts item=att}
                    {if $att != "multiple"}
                        {assign var="attsString" value="$attsString $att"}
                    {/if}
                {/foreach}
                <input type="hidden" name="{$field.name}" value="" {$attsString}>
                {$field.name="`$field.name`[]"}
                {if in_array('disabled', $field.atts)}
                    {html_options_extended option_hidden=$field.option_hidden option_disabled=$field.option_disabled id=$field.id class=$field.class name=$field.name options=$field.options selected=$field.selected disabled="disabled" multiple="multiple"}
                {else}
                    {html_options_extended option_hidden=$field.option_hidden option_disabled=$field.option_disabled id=$field.id class=$field.class name=$field.name options=$field.options selected=$field.selected multiple="multiple"}
                {/if}
            {else}

                {if in_array('disabled', $field.atts)}
                    {html_options_extended option_hidden=$field.option_hidden option_disabled=$field.option_disabled id=$field.id class=$field.class name=$field.name options=$field.options selected=$field.selected disabled="disabled"}
                {elseif in_array('data-placeholder', $field.atts)}
                    {html_options_extended option_hidden=$field.option_hidden option_disabled=$field.option_disabled id=$field.id class=$field.class name=$field.name options=$field.options selected=$field.selected data-placeholder=$field.atts[1]}
                {else}
                    {html_options_extended option_hidden=$field.option_hidden option_disabled=$field.option_disabled id=$field.id class=$field.class name=$field.name options=$field.options selected=$field.selected}
                {/if}
            {/if}

            {if !empty($field.spinner)}<span class="twer-input-spinner position-absolute spinner m-0"></span>{/if}
        {/if}

        {if 'selectNew' === $field.type}
            {if !empty($field.label_inline)}
                <label for="{$field.id}">{$field.label_inline}</label>
            {/if}

            {html_select_extended id=$field.id class=$field.class name=$field.name options=$field.options selected=$field.selected multiple=$field.isMultiple}
        {/if}

        {if $field.type === 'text' || $field.type === 'url' || $field.type === 'tel' || $field.type === 'email' || $field.type === 'number'}
            {if !empty($field.label_inline)}
                <label for="{$field.id}">{$field.label_inline}</label>
            {/if}



            {if !empty($field.append)}<div class="input-group flex-nowrap input-group-sm">{/if}
            <input type="{$field.type}" class="{$field.class}" id="{$field.id}" name="{$field.name}" value="{$field.value}" placeholder="{$field.placeholder}" {' '|implode:$field.atts}>
            {if !empty($field.append)}
                <span class="input-group-text">{$field.append}</span>
            {/if}

            {if !empty($field.append)}</div>{/if}

            {if !empty($field.help)}
                <a href="#" class="twer-help-tooltip"  data-bs-placement="top" data-bs-toggle="tooltip" title="{$field.help}"><span class="dashicons dashicons-editor-help"></span></a>
            {/if}

            {if !empty($field.spinner)}<span class="twer-input-spinner position-absolute spinner m-0"></span>{/if}



        {/if}

        {if 'textarea' === $field.type}
            <textarea class="{$field.class}" name="{$field.name}" id="{$field.id}" placeholder="{$field.placeholder}" {' '|implode:$field.atts}>{$field.value}</textarea>
        {/if}

        {if 'range' === $field.type}
            <input type="range" name="{$field.name}" id="{$field.id}" value="{$field.value}" class="custom-range {$field.class}" {' '|implode:$field.atts}>
        {/if}

        {if 'checkbox' === $field.type}
            {if 'default' === $field.style}
                <div class="form-check">
                    <input type="hidden" name="{$field.name}" value="" {' '|implode:$field.atts}>
                    {html_checkboxes_extended id=$field.id name=$field.name class="form-check-input" labels=false values=[true] checked=$field.checked}
                    {if !empty($field.label_inline)}
                        <label class="form-check-label" for="{$field.id}">
                            {$field.label_inline}
                        </label>
                    {/if}
                </div>
            {else}
                <label for="{$field.id}" class="{$field.class}">
                    <input type="hidden" name="{$field.name}" value="" {' '|implode:$field.atts}>
                    {if !empty($field.label_inline)}
                        <span class="twer-switcher__label">{$field.label_inline}</span>
                    {/if}
                    <span class="twer-switcher__inner">
                        {if in_array('disabled', $field.atts)}
                            {html_checkboxes_extended class=$field.class_input id=$field.id name=$field.name labels=false values=[true] checked=$field.checked disabled="disabled"}
                        {else}
                            {html_checkboxes_extended class=$field.class_input id=$field.id name=$field.name labels=false values=[true] checked=$field.checked}
                        {/if}
                        <span class="twer-switcher__slider"></span>
                    </span>
                </label>
            {/if}
        {/if}

        {if 'colorpicker' === $field.type}
            {if !empty($field.label_inline)}
                <label>{$field.label_inline}</label>
            {/if}
            <div class="twer-colorpicker js-twer-colorpicker">
                <input type="hidden" class="js-twer-colorpicker-color" id="{$field.id}" name="{$field.name}" value="{$field.value}">
                <input type="hidden" class="js-twer-colorpicker-custom-color" name="default_color" value="{$field.custom_colors}">
                <button type="button" class="btn btn-sm btn-outline-dark js-twer-color-picker-btn"><span class="twer-colorpicker__cell-color js-twer-colorpicker-cell" style="background-color: {$field.value};"></span>{$field.label_colorpicker}</button>
                <div class="twer-colorpicker__palette js-twer-colorpicker-palette" acp-palette="{$field.extends_colors}" data-default-palette="{$field.colors}"></div>
            </div>

            {if !empty($field.note)}
                <p class="twer-note">{$field.note}</p>
            {/if}
        {/if}

        {if 'new-colorpicker' === $field.type}
            {if !empty($field.label_inline)}
                <label>{$field.label_inline}</label>
            {/if}
            <div class="twer-colorpicker">
                <button {' '|implode:$field.atts} data-twer-reorder-hsl-rgb="yes" type="button" class="btn btn-sm btn-outline-dark js-twer-color-picker" id="{$field.id}-picker-btn" data-bs-placement="top" data-bs-animation="true" data-bs-trigger="manual" data-bs-offset="50,2"  data-bs-sanitize="false" data-bs-html="true" data-bs-custom-class="twer-colorpicker-popover" data-bs-title="Colorpicker" data-bs-toggle="popover">
                    <input type="hidden" name="{$field.name}" id="{$field.id}" class="js-twer-color-picker-input" data-twer-default-value="rgba(255, 255, 251, 1)" value="{$field.value}">
                    <span class="twer-colorpicker__cell-color js-twer-color-picker-placeholder"></span>
                    {$field.label_colorpicker}
                </button>
            </div>

            {if !empty($field.note)}
                <p class="twer-note">{$field.note}</p>
            {/if}
        {/if}

        {if 'iconpicker' === $field.type}
            <input type="text" name="{$field.name}" hidden class="js-twer-iconpicker {$field.class}" id="{$field.id}" value="{$field.value}">
        {/if}

        {if 'file' === $field.type}
            <div class="twer-form-group">
                <div class="twer-gpx-upload-panel" id="js-twer-gpx-upload-panel">
                    <p class="hide-if-no-js" id="js-twer-attach-container"
                       style="display: none">
                        <button type="button" class="twer-attach__add-file" id="js-twer-attach__add-file" style="display: none"><a href="#add" id="js-twer-gpx-upload">{$field.label_image_add}</a></button>
                    </p>

                    <div class="twer-attach__actions js-twer-attach-actions"
                         style="display: none;" id="js-twer-attach-actions">
                        <button type="button" class="button js-twer-attach-remove" id="js-twer-attach-remove">{$field.label_image_remove}</button>
                        <button type="button" class="button js-twer-attach-add" id="js-twer-attach-change">{$field.label_image_change}</button>
                    </div>
                </div>
            </div>
            <div class="trew-error-message" id="gpxErrorMessage" style="display: none">
                This type of GPX file is not supported.
            </div>
        {/if}

        {if 'image' === $field.type}
            <div class="twer-attach js-twer-attach-wrap" {' '|implode:$field.atts}>

                <div class="twer-attach__thumb js-twer-attach-thumb">
                    {if !empty($field.image)}
                        {if $field.is_image}
                            <img src="{$field.image}" alt="">
                        {else}
                            <div class="twer-app-file" style="white-space: nowrap;">{$field.image|basename}</div>
                        {/if}
                    {/if}
                    <button type="button" class="btn btn-outline-light twer-attach__add-media js-twer-attach-add" style="{if !empty($field.value)}display:none;{else}display:block;{/if}">{$field.label_image_add}</button>
                    <input type="hidden" class="js-twer-attach-id-input" name="{$field.name}" id="{$field.id}" value="{$field.value}">
                    <input type="hidden" class="js-twer-attach-url-input" name="{$field.name_url}" id="{$field.id}_url" value="{$field.value_url}">
                </div>

                <div class="twer-attach__actions js-twer-attach-actions" style="{if !empty($field.value)}display:block;{else}display:none;{/if}">
                    <button type="button" class="button js-twer-attach-remove">{$field.label_image_remove}</button>
                    <button type="button" class="button js-twer-attach-add">{$field.label_image_change}</button>
                </div>
            </div>
        {/if}

        {if 'gallery' === $field.type}
            <div class="twer-attach-gallery js-twer-attach-gallery-wrap">
                {if !empty($field.gallery_images)}
                    {foreach $field.gallery_images as $thumb}
                        <div class="twer-attach-gallery__thumb" data-id="{$thumb}">
                            <a href="#" class="twer-attach-gallery__remove js-twer-attach-gallery-remove" title="{$field.label_image_remove}"></a>
                            <img src="{$thumb@key}" alt="{$thumb}">
                        </div>
                    {/foreach}
                {/if}
                <button type="button" class="btn btn-outline-light twer-attach-gallery__add-media js-twer-attach-gallery-add"></button>
                <input type="hidden" name="{$field.name}" value="{$field.value}">
            </div>
        {/if}

        {if 'button' === $field.type}
            <button type="button" id="{$field.id}" class="{$field.class}" {' '|implode:$field.atts}>{$field.label_inline}</button>
        {/if}

        {if 'radios' === $field.type}
            {html_radios_extended name=$field.name atts=$field.atts options=$field.options label_ids=$field.label_ids selected=$field.selected separator=$field.separator}
        {/if}

        {if 'html' === $field.type}
            {$field.value}
        {/if}

        {if isset($field.extra)}
            <div class="form-extra d-none">
                {foreach $field.extra as $extra}
                    {include file='fields.tpl' field=$extra}
                {/foreach}
            </div>
        {/if}
    </div>

    {if !empty($field.bottom_note.text)}
        <div class="col-12">
            {if isset($field.bottom_note.class)}
                <p style="font-size: 14px; margin-bottom: 0; margin-top: -1px; color: #6B7280; font-weight: 300; word-break: break-word; overflow-wrap: anywhere;" class="description {$field.bottom_note.class}">{$field.bottom_note.text}</p>
            {else}
                <p style="font-size: 14px; margin-bottom: 0; margin-top: -1px; color: #6B7280; font-weight: 300; word-break: break-word; overflow-wrap: anywhere;" class="description">{$field.bottom_note.text}</p>
            {/if}
        </div>
    {/if}
{/if}
