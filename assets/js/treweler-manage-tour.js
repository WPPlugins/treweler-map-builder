/******/ (function() { // webpackBootstrap
/******/ 	"use strict";
var __webpack_exports__ = {};
/*!**********************************************!*\
  !*** ./src/js/admin/treweler-manage-tour.js ***!
  \**********************************************/


class TrewelerManageTour {
  toggleTourNumberFields(value) {
    if (value) {
      document.getElementsByClassName('section-treweler-tour-numbered-markers-style')[0].classList.remove('d-none');
      document.getElementsByClassName('section-treweler-tour-numbered-markers-start-from')[0].classList.remove('d-none');
      document.getElementsByClassName('section-treweler-tour-numbered-markers-offset')[0].classList.remove('d-none');
    } else {
      document.getElementsByClassName('section-treweler-tour-numbered-markers-style')[0].classList.add('d-none');
      document.getElementsByClassName('section-treweler-tour-numbered-markers-start-from')[0].classList.add('d-none');
      document.getElementsByClassName('section-treweler-tour-numbered-markers-offset')[0].classList.add('d-none');
    }
  }

  constructor() {
    const $tourNumberedMarkers = document.getElementById('treweler-tour-numbered-markers');
    this.toggleTourNumberFields($tourNumberedMarkers.checked);
    $tourNumberedMarkers.addEventListener('change', e => {
      this.toggleTourNumberFields(e.target.checked);
    });
  }

}

new TrewelerManageTour();
/******/ })()
;
//# sourceMappingURL=treweler-manage-tour.js.map