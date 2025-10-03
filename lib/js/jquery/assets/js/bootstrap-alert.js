/* ==========================================================
 * bootstrap-alert.js v2.0.1
 * http://twitter.github.com/bootstrap/javascript.html#alerts
 * ==========================================================
 * Copyright 2012 Twitter, Inc.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 * ========================================================== */

var $j = jQuery.noConflict();

!function( $j ){

  "use strict"

 /* ALERT CLASS DEFINITION
  * ====================== */

  var dismiss = '[data-dismiss="alert"]'
    , Alert = function ( el ) {
        $j(el).on('click', dismiss, this.close)
      }

  Alert.prototype = {

    constructor: Alert

  , close: function ( e ) {
      var $jthis = $j(this)
        , selector = $jthis.attr('data-target')
        , $jparent

      if (!selector) {
        selector = $jthis.attr('href')
        selector = selector && selector.replace(/.*(?=#[^\s]*$j)/, '') //strip for ie7
      }

      $jparent = $j(selector)
      $jparent.trigger('close')

      e && e.preventDefault()

      $jparent.length || ($jparent = $jthis.hasClass('alert') ? $jthis : $jthis.parent())

      $jparent
        .trigger('close')
        .removeClass('in')

      function removeElement() {
        $jparent
          .trigger('closed')
          .remove()
      }

      $j.support.transition && $jparent.hasClass('fade') ?
        $jparent.on($j.support.transition.end, removeElement) :
        removeElement()
    }

  }


 /* ALERT PLUGIN DEFINITION
  * ======================= */

  $j.fn.alert = function ( option ) {
    return this.each(function () {
      var $jthis = $j(this)
        , data = $jthis.data('alert')
      if (!data) $jthis.data('alert', (data = new Alert(this)))
      if (typeof option == 'string') data[option].call($jthis)
    })
  }

  $j.fn.alert.Constructor = Alert


 /* ALERT DATA-API
  * ============== */

  $j(function () {
    $j('body').on('click.alert.data-api', dismiss, Alert.prototype.close)
  })

}( window.jQuery );