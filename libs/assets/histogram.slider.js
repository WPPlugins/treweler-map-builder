;(function($, window, document, undefined) {
    var pluginName = "histogramSlider",
      dataKey    = "plugin_" + pluginName;


    function getBinRange(rangePerBin, index, sliderMin) {
        return [
            rangePerBin * index + sliderMin,
            rangePerBin * (index + 1) + sliderMin
        ];
    }


    function calculateHeightRatio(bins, histogramHeight) {
        var maxValue = Math.max.apply(null, bins);
        return maxValue > 0 ? histogramHeight / maxValue : 1;
    }


    function updateHistogram(selectedRange, sliderMin, rangePerBin, histogramName) {
        var leftValue  = selectedRange[0],
          rightValue = selectedRange[1];

        $("#" + histogramName + " .twer-histogram__bar-bin--in-range").each(function(index, bin) {
            var binRange = getBinRange(rangePerBin, index, sliderMin),
              opacity;


            if (binRange[1] <= rightValue) {

                if (leftValue >= binRange[1])         opacity = 0;

                else if (leftValue <= binRange[0])    opacity = 1;

                else                                  opacity = 1 - (leftValue - binRange[0]) / rangePerBin;
            }

            else if (binRange[0] >= leftValue) {

                if (rightValue >= binRange[1])        opacity = 1;

                else if (rightValue <= binRange[0])   opacity = 0;

                else                                  opacity = (rightValue - binRange[0]) / rangePerBin;
            }

            else {
                opacity = 1;
            }

            $(bin).css("opacity", opacity);
        });
    }


    function Plugin($element, options) {
        this.$el     = $element;
        this.options = $.extend({
            sliderRange:    [0, 1000000],
            optimalRange:   null,
            selectedRange:  [0, 0],
            height:         200,
            numberOfBins:   40,
            gap:            1,
            borderRadius:   5,
            backgroundColorInRange:   '#374151',
            backgroundColorOutOfRange:'#D1D5DB',
            data:           { items: [] }
        }, options);
        this.init();
    }

    Plugin.prototype.init = function() {
        var self = this,
          opt = self.options;


        $(document).off('twer-filter-range-change.' + dataKey);


        var nBins     = parseInt(opt.numberOfBins, 10) || 1,
          range     = opt.sliderRange[1] - opt.sliderRange[0],
          perBin    = range / nBins,
          bins      = new Array(nBins).fill(0);


        opt.data.items.forEach(function(item) {
            var idx = Math.floor((item.value - opt.sliderRange[0]) / perBin),
              cnt = item.count ? parseInt(item.count, 10) : 1;
            if (idx >= 0 && idx < nBins) bins[idx] += cnt;
        });


        var ratio = calculateHeightRatio(bins, opt.height);


        var histId = self.$el.attr('id') + "-histogram";
        self.$el.empty().append(
          `<div class="twer-histogram" id="${histId}" style="
         display:flex;
         gap:${opt.gap}px;
         height:${opt.height}px;
       "></div>`
        );


        for (var i = 0; i < nBins; i++) {
            var cnt      = bins[i],
              px       = Math.max(1, Math.round(cnt * ratio)),
              binRange = getBinRange(perBin, i, opt.sliderRange[0]),
              isOpt    = Array.isArray(opt.optimalRange)
                         && opt.optimalRange[0] <= binRange[0]
                         && binRange[1] <= opt.optimalRange[1],
              inClass  = isOpt
                ? "twer-histogram__bar-bin--color-optimal-selected"
                : "twer-histogram__bar-bin--color-selected",
              outClass = isOpt
                ? "twer-histogram__bar-bin--color-optimal"
                : "twer-histogram__bar-bin--color",
              radius   = `border-top-left-radius:${opt.borderRadius}px;
                      border-top-right-radius:${opt.borderRadius}px;`;

            var bar = `
        <div class="twer-histogram__bar">
                <div class="twer-histogram__bar-inner" style="
                      
                         height:${px}px;
                  
                       
                       ">
                  <div class="twer-histogram__bar-bin twer-histogram__bar-bin--in-range ${inClass}"
                       style="
                        
                         background-color:${opt.backgroundColorInRange};
                          ${radius}
                       "></div>
                  <div class="twer-histogram__bar-bin twer-histogram__bar-bin--out-of-range ${outClass}"
                       style="
                        
                         background-color:${opt.backgroundColorOutOfRange};
                          ${radius}
                       "></div>
               </div>
        </div>`;
            $("#" + histId).append(bar);
        }


        $(document).on(
          'twer-filter-range-change.' + dataKey,
          function(e, action, ev, ui, filterId, $slider) {
              var vals    = $slider.slider('option','values'),
                min0    = $slider.data('default-value-min'),
                max0    = $slider.data('default-value-max'),
                bins0   = $slider.data('twer-histogram-bins') || nBins,
                per0    = (max0 - min0) / bins0,
                histN   = $slider.closest('.js-twer-filter-form-range')
                .find('.js-twer-histogram').attr('id') + '-histogram';
              updateHistogram(vals, min0, per0, histN);
          }
        );


        updateHistogram(opt.selectedRange, opt.sliderRange[0], perBin, histId);
    };


    $.fn[pluginName] = function(opts) {
        return this.each(function() {
            var $self = $(this),
              inst  = $self.data(dataKey);
            if (inst) {
                inst.options = $.extend(inst.options, opts);
                inst.init();
            } else {
                $self.data(dataKey, new Plugin($self, opts));
            }
        });
    };

    Plugin.prototype.reset = function() {
        this.init();
    };


    $.fn[pluginName + "Reset"] = function() {
        return this.each(function() {
            var inst = $(this).data(dataKey);
            if (inst) {
                inst.reset();
            }
        });
    };
}(jQuery, window, document));
