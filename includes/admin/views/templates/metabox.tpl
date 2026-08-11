<div class="twer-root" id="{$settings.root_id}">
    <div class="twer-settings">
        <div class="twer-settings__body">
            <div class="container-fluid p-0">
                <div class="row">
                    {if !empty($tabs) }
                        <div class="col-md-3 col-lg-3 col-xl-2 pe-md-0">
                            <nav class="twer-tabs h-100">
                                {include file='tabs.tpl' tabs=$tabs id="twer-nav-tab"}
                            </nav>
                        </div>
                    {/if}

                    {if !empty($tabs) }
                        <div class="col-md-9 col-lg-9 col-xl-10 ps-md-0">
                            <div class="tab-content" id="twer-nav-tabContent">
                                {foreach $fields as $tab_fields}
                                    <div class="tab-pane {if $tab_fields@first}show active{/if}" id="twer-nav-{$tab_fields@key}" role="tabpanel" aria-labelledby="twer-nav-{$tab_fields@key}-tab">
                                        {if !empty($nestedTabs)}
                                            {include file='table.tpl' fields=$tab_fields settings=$settings}

                                            {if array_key_exists($tab_fields@key, $nestedTabs )}
                                                {foreach $nestedTabs as $nestedTab}
                                                    {if $tab_fields@key === $nestedTab.rootTab}
                                                        <nav class="twer-tabs twer-tabs--horizontal">
                                                            {assign var="__cls" value=''}
                                                            {if isset($nestedTab.class) && $nestedTab.class|@trim ne ''}
                                                                {assign var="__cls" value=$nestedTab.class}
                                                            {/if}

                                                            {include file='tabs.tpl'
                                                            tabs=$nestedTab.tabs
                                                            class=$__cls
                                                            id="twer-nav-tab-nested-{$nestedTab.rootTab}"}
                                                        </nav>
                                                        <div class="tab-content" id="twer-nav-tabNestedContent-{$nestedTab.rootTab}">
                                                            {foreach $nestedTab.tabs as $tab}
                                                                <div class="tab-pane {if $tab@first}show active{/if}" id="twer-nav-{$tab@key}" role="tabpanel" aria-labelledby="twer-nav-{$tab@key}-tab">
                                                                    {include file='table.tpl' fields=$nestedFields[$tab@key] settings=$settings}
                                                                </div>
                                                            {/foreach}
                                                        </div>
                                                    {/if}
                                                {/foreach}
                                            {/if}
                                        {else}
                                            {include file='table.tpl' fields=$tab_fields settings=$settings}
                                        {/if}
                                    </div>
                                {/foreach}
                            </div>
                        </div>
                    {else}
                        <div class="col-12">
                            {include file='table.tpl' fields=$fields settings=$settings}
                        </div>
                    {/if}

                </div>
            </div>
        </div>
    </div>
</div>

