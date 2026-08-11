<div class="table-responsive">
    <table class="{$settings.table_class}">
        <tbody>
        {foreach $fields as $field}
            <tr data-row-id="{$field.row_id}" {if !empty($field.row_class)}class="{$field.row_class}"{/if} {$field.row_atts}>
                {if $field.type === 'message'}
                    <td class="{$settings.table_td_class}" {$field.style}>{$field.value}</td>
                {else}
                    {if isset($field.label)}
                        <th class="{$settings.table_th_class} {$field.labelThClass}">
                            {if !empty($field.label)}
                                <div class="twer-cell__label">
                                    {if 'repeater'=== $field.type || 'group'=== $field.type || 'colorpicker'=== $field.type || 'gallery'=== $field.type || 'image'=== $field.type}
                                        {$field.label}
                                    {else}
                                        <label for="{$field.id}">{$field.label}</label>
                                    {/if}

                                    {if $field.labelThDescription}
                                        <div class="twer-cell__description">{$field.labelThDescription}</div>{/if}
                                </div>
                            {/if}
                        </th>
                    {/if}
                    <td class="{$settings.table_td_class}">
                        <div class="form-row align-items-stretch">
                            {if 'group'=== $field.type}
                                {foreach $field.group as $field_in_group}

                                    {if 'repeater'=== $field_in_group.type}
                                        <div class="{$field_in_group.group_class}">
                                            <div class="twer-repeater js-twer-repeater" id="{$field_in_group.id}" {' '|implode:$field_in_group.atts}>

                                                <input type="hidden" name="{$field_in_group.name}">
                                                {if $field_in_group.template}
                                                    <template class="js-twer-repeater-template">
                                                        <div class="accordion-item js-twer-repeater-item">
                                                            <h2 class="accordion-header">
                                                                <button class="accordion-button collapsed js-twer-repeater-handle" type="button" data-bs-toggle="collapse" data-bs-target="#{$field_in_group.template.collapse_id}" aria-expanded="false" aria-controls="{$field_in_group.template.collapse_id}">
                                                                    <span class="js-twer-repeater-label">{$field_in_group.template.label}</span>
                                                                    {if $field_in_group.remove}<span class="accordion-button-remove js-twer-accordion-item-remove"></span>{/if}
                                                                </button>
                                                            </h2>

                                                            <div id="{$field_in_group.template.collapse_id}" class="accordion-collapse collapse">
                                                                <div class="accordion-body p-0">

                                                                    <div class="table-responsive">
                                                                        <table class="table">
                                                                            <tbody>
                                                                            {foreach $field_in_group.template.fields as $repeater_fields}
                                                                                <tr data-row-id="{$repeater_fields.row_id}" {if !empty($repeater_fields.row_class)}class="{$repeater_fields.row_class}"{/if} {$repeater_fields.row_atts}>
                                                                                    <th class="{$settings.table_th_class} {$repeater_fields.labelThClass}">
                                                                                        <div class="twer-cell__label">
                                                                                            {if 'group'=== $repeater_fields.type || 'colorpicker'=== $repeater_fields.type || 'gallery'=== $repeater_fields.type || 'image'=== $repeater_fields.type}
                                                                                                {$repeater_fields.label}
                                                                                            {else}
                                                                                                <label for="{$repeater_fields.id}">{$repeater_fields.label}</label>
                                                                                            {/if}
                                                                                        </div>
                                                                                    </th>
                                                                                    <td class="{$settings.table_td_class}">
                                                                                        <div class="form-row align-items-stretch">
                                                                                            {if 'group'=== $repeater_fields.type}
                                                                                                {foreach $repeater_fields.group as $field_in_group}
                                                                                                    {include file='fields.tpl' field=$field_in_group}
                                                                                                {/foreach}
                                                                                            {else}
                                                                                                {include file='fields.tpl' field=$repeater_fields}
                                                                                            {/if}
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                            {/foreach}


                                                                            </tbody>
                                                                        </table>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>


                                                    </template>
                                                {/if}

                                                <div class="accordion js-twer-repeater-list" data-twer-enable-sort="true">
                                                    {foreach $field_in_group.group as $key => $repeater_items}
                                                        <div class="accordion-item js-twer-repeater-item">
                                                            <h2 class="accordion-header">
                                                                <button class="accordion-button collapsed js-twer-repeater-handle" type="button" data-bs-toggle="collapse" data-bs-target="#{$repeater_items.collapse_id}" aria-expanded="false" aria-controls="{$repeater_items.collapse_id}">
                                                                    <span class="js-twer-repeater-label">{$repeater_items.label}</span>
                                                                    {if $field_in_group.remove}<span class="accordion-button-remove js-twer-accordion-item-remove"></span>{/if}
                                                                </button>
                                                            </h2>

                                                            <div id="{$repeater_items.collapse_id}" class="accordion-collapse collapse">
                                                                <div class="accordion-body p-0">

                                                                    <div class="table-responsive">
                                                                        <table class="table">
                                                                            <tbody>


                                                                            {foreach $repeater_items.fields as $repeater_fields}
                                                                                <tr data-row-id="{$repeater_fields.row_id}" {if !empty($repeater_fields.row_class)}class="{$repeater_fields.row_class}"{/if} {$repeater_fields.row_atts}>
                                                                                    <th class="{$settings.table_th_class} {$repeater_fields.labelThClass}">
                                                                                        <div class="twer-cell__label">
                                                                                            {if 'group'=== $repeater_fields.type || 'colorpicker'=== $repeater_fields.type || 'gallery'=== $repeater_fields.type || 'image'=== $repeater_fields.type}
                                                                                                {$repeater_fields.label}
                                                                                            {else}
                                                                                                <label for="{$repeater_fields.id}">{$repeater_fields.label}</label>
                                                                                            {/if}
                                                                                        </div>
                                                                                    </th>
                                                                                    <td class="{$settings.table_td_class}">
                                                                                        <div class="form-row align-items-stretch">
                                                                                            {if 'group'=== $repeater_fields.type}
                                                                                                {foreach $repeater_fields.group as $field_in_group}
                                                                                                    {include file='fields.tpl' field=$field_in_group}
                                                                                                {/foreach}
                                                                                            {else}
                                                                                                {include file='fields.tpl' field=$repeater_fields}
                                                                                            {/if}
                                                                                        </div>
                                                                                    </td>
                                                                                </tr>
                                                                            {/foreach}


                                                                            </tbody>
                                                                        </table>
                                                                    </div>

                                                                </div>
                                                            </div>
                                                        </div>
                                                    {/foreach}
                                                </div>
                                            </div>
                                        </div>
                                    {else}
                                        {include file='fields.tpl' field=$field_in_group}
                                    {/if}

                                {/foreach}
                            {elseif 'repeater' === $field.type}
                                <div class="form-group col-12">
                                    <div class="twer-repeater js-twer-repeater">
                                        <div class="accordion js-twer-repeater-list" data-twer-enable-sort>
                                            {foreach $field.group as $key => $repeater_items}
                                                <div class="accordion-item js-twer-repeater-item">
                                                    <h2 class="accordion-header">
                                                        <button class="accordion-button collapsed js-twer-repeater-handle" type="button" data-bs-toggle="collapse" data-bs-target="#{$repeater_items.collapse_id}" aria-expanded="false" aria-controls="{$repeater_items.collapse_id}">
                                                            <span class="js-twer-repeater-label">{$repeater_items.label}</span>
                                                            {if $field.remove}<span class="accordion-button-remove js-twer-accordion-item-remove"></span>{/if}
                                                        </button>
                                                    </h2>

                                                    <div id="{$repeater_items.collapse_id}" class="accordion-collapse collapse">
                                                        <div class="accordion-body p-0">

                                                            <div class="table-responsive">
                                                                <table class="table">
                                                                    <tbody>


                                                                    {foreach $repeater_items.fields as $repeater_fields}
                                                                        <tr {if !empty($field.row_class)}class="{$field.row_class}"{/if}>
                                                                            <th class="{$settings.table_th_class} {$field.labelThClass}">
                                                                                <div class="twer-cell__label">
                                                                                    {if 'group'=== $repeater_fields.type || 'colorpicker'=== $repeater_fields.type || 'gallery'=== $repeater_fields.type || 'image'=== $repeater_fields.type}
                                                                                        {$repeater_fields.label}
                                                                                    {else}
                                                                                        <label for="{$repeater_fields.id}">{$repeater_fields.label}</label>
                                                                                    {/if}
                                                                                </div>
                                                                            </th>
                                                                            <td class="{$settings.table_td_class}">
                                                                                <div class="form-row align-items-stretch">
                                                                                    {if 'group'=== $repeater_fields.type}
                                                                                        {foreach $repeater_fields.group as $field_in_group}
                                                                                            {include file='fields.tpl' field=$field_in_group}
                                                                                        {/foreach}
                                                                                    {else}
                                                                                        {include file='fields.tpl' field=$repeater_fields}
                                                                                    {/if}
                                                                                </div>
                                                                            </td>
                                                                        </tr>
                                                                    {/foreach}


                                                                    </tbody>
                                                                </table>
                                                            </div>

                                                        </div>
                                                    </div>
                                                </div>
                                            {/foreach}
                                        </div>
                                    </div>
                                </div>
                            {else}
                                {include file='fields.tpl' field=$field}
                            {/if}

                            {if !empty($field.row_controls)}
                                {foreach $field.row_controls as $control}
                                    {$control}
                                {/foreach}
                            {/if}
                        </div>
                    </td>
                {/if}
            </tr>
        {/foreach}
        </tbody>
    </table>
</div>
