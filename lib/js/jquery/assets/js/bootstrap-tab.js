/* ========================================================
 * bootstrap-tab.js v2.0.1
 * http://twitter.github.com/bootstrap/javascript.html#tabs
 * ========================================================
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
 * ======================================================== */
var $j = jQuery.noConflict();

!function( $j ){

  "use strict"

 /* TAB CLASS DEFINITION
  * ==================== */

  var Tab = function ( element ) {
    this.element = $j(element)
  }

  Tab.prototype = {

    constructor: Tab

  , show: function () {
      var $jthis = this.element
        , $jul = $jthis.closest('ul:not(.dropdown-menu)')
        , selector = $jthis.attr('data-target')
        , previous
        , $jtarget

      if (!selector) {
        selector = $jthis.attr('href')
        selector = selector && selector.replace(/.*(?=#[^\s]*$j)/, '') //strip for ie7
      }

      if ( $jthis.parent('li').hasClass('active') ) return

      previous = $jul.find('.active a').last()[0]

      $jthis.trigger({
        type: 'show'
      , relatedTarget: previous
      })

      $jtarget = $j(selector)

      this.activate($jthis.parent('li'), $jul)
      this.activate($jtarget, $jtarget.parent(), function () {
        $jthis.trigger({
          type: 'shown'
        , relatedTarget: previous
        })
      })
    }

  , activate: function ( element, container, callback) {
      var $jactive = container.find('> .active')
        , transition = callback
            && $j.support.transition
            && $jactive.hasClass('fade')

      function next() {
        $jactive
          .removeClass('active')
          .find('> .dropdown-menu > .active')
          .removeClass('active')

        element.addClass('active')

        if (transition) {
          element[0].offsetWidth // reflow for transition
          element.addClass('in')
        } else {
          element.removeClass('fade')
        }

        if ( element.parent('.dropdown-menu') ) {
          element.closest('li.dropdown').addClass('active')
        }

        callback && callback()
      }

      transition ?
        $jactive.one($j.support.transition.end, next) :
        next()

      $jactive.removeClass('in')
    }
  }


 /* TAB PLUGIN DEFINITION
  * ===================== */

  $j.fn.tab = function ( option ) {
    return this.each(function () {
      var $jthis = $j(this)
        , data = $jthis.data('tab')
      if (!data) $jthis.data('tab', (data = new Tab(this)))
      if (typeof option == 'string') data[option]()
    })
  }

  $j.fn.tab.Constructor = Tab


 /* TAB DATA-API
  * ============ */

  $j(function () {
    $j('body').on('click.tab.data-api', '[data-toggle="tab"], [data-toggle="pill"]', function (e) {
      e.preventDefault()
      $j(this).tab('show')
    })
  })

}( window.jQuery );