<?php
/**
 * Filter: Select
 * This template can be overridden by copying it to yourtheme/treweler/filters/select.php.
 * HOWEVER, on occasion Treweler will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see         https://docs.treweler.com/document/template-structure/
 * @package     Treweler\Templates
 * @version     1.13
 */
?>
<template id="js-twer-filter-select">
    <div class="twer-filter-select form-group js-twer-filter-form-select">

        <label class="twer-filter-label js-twer-filter-label"></label>

        <div class="position-relative d-flex align-items-center">
            <button type="button" class="btn twer-reset-select-btn js-twer-reset-select-btn d-none">
                <svg width="9" height="9">
                    <use xlink:href="#reset-icon"></use>
                </svg>
            </button>
            <select class="form-control form-control-sm js-twer-filter-select">
                <option></option>
            </select>
        </div>
    </div>
</template>
