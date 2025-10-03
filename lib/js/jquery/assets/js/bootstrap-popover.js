/* ===========================================================
 * bootstrap-popover.js v2.0.1
 * http://twitter.github.com/bootstrap/javascript.html#popovers
 * ===========================================================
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
 * =========================================================== */
var $j = jQuery.noConflict();

!function( $j ) {

 "use strict"

  var Popover = function ( element, options ) {
    this.init('popover', element, options)
  }

  /* NOTE: POPOVER EXTENDS BOOTSTRAP-TOOLTIP.js
     ========================================== */

  Popover.prototype = $j.extend({}, $j.fn.tooltip.Constructor.prototype, {

    constructor: Popover

  , setContent: function () {
      var $jtip = this.tip()
        , title = this.getTitle()
        , content = this.getContent()

      $jtip.find('.popover-title')[ $j.type(title) == 'object' ? 'append' : 'html' ](title)
      $jtip.find('.popover-content > *')[ $j.type(content) == 'object' ? 'append' : 'html' ](content)

      $jtip.removeClass('fade top bottom left right in')
    }

  , hasContent: function () {
      return this.getTitle() || this.getContent()
    }

  , getContent: function () {
      var content
        , $je = this.$jelement
        , o = this.options

      content = $je.attr('data-content')
        || (typeof o.content == 'function' ? o.content.call($je[0]) :  o.content)

      content = content.toString().replace(/(^\s*|\s*$j)/, "")

      return content
    }

  , tip: function() {
      if (!this.$jtip) {
        this.$jtip = $j(this.options.template)
      }
      return this.$jtip
    }

  })


 /* POPOVER PLUGIN DEFINITION
  * ======================= */

  $j.fn.popover = function ( option ) {
    return this.each(function () {
      var $jthis = $j(this)
        , data = $jthis.data('popover')
        , options = typeof option == 'object' && option
      if (!data) $jthis.data('popover', (data = new Popover(this, options)))
      if (typeof option == 'string') data[option]()
    })
  }

  $j.fn.popover.Constructor = Popover

  $j.fn.popover.defaults = $j.extend({} , $j.fn.tooltip.defaults, {
    placement: 'right'
  , content: ''
  , template: '<div class="popover"><div class="arrow"></div><div class="popover-inner"><h3 class="popover-title"></h3><div class="popover-content"><p></p></div></div></div>'
  })

}( window.jQuery );