{* Smarty template for Treweler settings page *}
<div class="wrap">
    <h1>{null|get_admin_page_title}</h1>
    <hr class="wp-header-end">
    {nocache}
        {null|settings_errors}
    {/nocache}
    <form method="post" action="options.php">
        {'treweler-options'|settings_fields}

        <div id="poststuff">
            <div id="post-body" class="metabox-holder columns-1">
                <div id="postbox-container-2" class="postbox-container">
                    <div class="postbox">
                        <div class="inside">
                            <div class="twer-root">
                                <div class="twer-settings">
                                    <div class="twer-settings__body">
                                        <div class="container-fluid p-0">
                                            <div class="row">
                                                <div class="col-md-3 col-lg-3 col-xl-2 pe-md-0">
                                                    <nav class="twer-tabs h-100">
                                                        <div class="nav nav-tabs" id="twer-nav-tab" role="tablist">
                                                            {foreach from=$tabs item=tab}
                                                                <a class="nav-link{if $tab.active} active{/if}"
                                                                   id="twer-nav-{$tab.id}-tab"
                                                                   data-bs-toggle="tab"
                                                                   href="#twer-nav-{$tab.id}"
                                                                   role="tab"
                                                                   aria-controls="twer-nav-{$tab.id}"
                                                                   aria-selected="{if $tab.active}true{else}false{/if}">
                                                                    {$tab.label}
                                                                </a>
                                                            {/foreach}
                                                        </div>
                                                    </nav>
                                                </div>

                                                <div class="col-md-9 col-lg-9 col-xl-10 ps-md-0">
                                                    <div class="tab-content" id="twer-nav-tabContent">
                                                        {foreach from=$tabs item=tab}
                                                            <div class="tab-pane{if $tab.active} show active{/if}"
                                                                 id="twer-nav-{$tab.id}"
                                                                 role="tabpanel"
                                                                 aria-labelledby="twer-nav-{$tab.id}-tab">
                                                                {if isset($tab.page)}
                                                                    {if $tab.render_type == 'plain'}
                                                                        {$tab.content nofilter}
                                                                    {else}
                                                                        {$tab.page|twer_do_settings_sections}
                                                                    {/if}
                                                                {/if}
                                                            </div>
                                                        {/foreach}
                                                    </div>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {null|submit_button}
    </form>
</div>
