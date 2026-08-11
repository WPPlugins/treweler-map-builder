{* $smarty.now|date_format:'%Y-%m-%d %H:%M:%S' *}
<div class="wrap">
    <h1>{null|get_admin_page_title}</h1>
    <hr class="wp-header-end">

    {if $free_addons_notice}
        <div class="notice notice-warning inline">
            <p>{$free_addons_notice['prefix']} <a href="{$free_addons_notice['url']}" target="_blank" rel="noopener noreferrer">{$free_addons_notice['label']}</a> {$free_addons_notice['suffix']}</p>
        </div>
    {/if}

    <div class="twer-root">
        <div class="twer-addons-row row">
            {foreach $addons as $addon}
                <div class="col-12">
                    <div class="twer-addon">
                        <a href="{$addon['link']['url']}" title="{$addon['title']}" class="twer-addon__thumbnail" target="_blank"><img src="{$addon['image']['src']}" alt="{$addon['title']}"></a>
                        <div class="twer-addon__body">
                            <div class="row">
                                <div class="col-12 col-xs2 mb-3 mb-xs2-0">
                                    <a href="{$addon['link']['url']}" title="{$addon['title']}" class="twer-addon__title" target="_blank">{$addon['title']}</a>
                                    <div class="twer-addon__description"><p>{$addon['description']}</p></div>
                                </div>
                                <div class="col-12 col-xs2-auto">
                                    <a href="{$addon['button']['link']}" class="btn twer-addon__button {$addon['button']['css_class']}" {$addon['button']['target']} title="{$addon['button']['label']}">{$addon['button']['label']}</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            {/foreach}
        </div>
    </div>
</div>
