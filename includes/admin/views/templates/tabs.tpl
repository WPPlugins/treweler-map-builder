
<div class="nav nav-tabs {if isset($class) && $class|@trim ne ''} {$class}{/if}" id="{$id}" role="tablist">
{foreach $tabs as $tab}
    {if isset($tab['title']) }
        <a class="nav-link {if $tab@first}active{/if} {$tab['class']}" id="twer-nav-{$tab@key}-tab" data-bs-toggle="tab"
           href="#twer-nav-{$tab@key}" role="tab" aria-controls="twer-nav-{$tab@key}"
           aria-selected="{if $tab@first}true{else}false{/if}">{$tab['title']}</a>
    {else}
        <a class="nav-link {if $tab@first}active{/if}" id="twer-nav-{$tab@key}-tab" data-bs-toggle="tab"
           href="#twer-nav-{$tab@key}" role="tab" aria-controls="twer-nav-{$tab@key}"
           aria-selected="{if $tab@first}true{else}false{/if}">{$tab}</a>
    {/if}
{/foreach}
</div>
