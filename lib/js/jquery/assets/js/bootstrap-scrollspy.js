/* =============================================================
 * bootstrap-scrollspy.js v2.0.1
 * http://twitter.github.com/bootstrap/javascript.html#scrollspy
 * =============================================================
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
 * ============================================================== */
var $j = jQuery.noConflict();

!function ( $j ) {

  "use strict"

  /* SCROLLSPY CLASS DEFINITION
   * ========================== */

  function ScrollSpy( element, options) {
    var process = $j.proxy(this.process, this)
      , $jelement = $j(element).is('body') ? $j(window) : $j(element)
      , href
    this.options = $j.extend({}, $j.fn.scrollspy.defaults, options)
    this.$jscrollElement = $jelement.on('scroll.scroll.data-api', process)
    this.selector = (this.options.target
      || ((href = $j(element).attr('href')) && href.replace(/.*(?=#[^\s]+$j)/, '')) //strip for ie7
      || '') + ' .nav li > a'
    this.$jbody = $j('body').on('click.scroll.data-api', this.selector, process)
    this.refresh()
    this.process()
  }

  ScrollSpy.prototype = {

      constructor: ScrollSpy

    , refresh: function () {
        this.targets = this.$jbody
          .find(this.selector)
          .map(function () {
            var href = $j(this).attr('href')
            return /^#\w/.test(href) && $j(href).length ? href : null
          })

        this.offsets = $j.map(this.targets, function (id) {
          return $j(id).position().top
        })
      }

    , process: function () {
        var scrollTop = this.$jscrollElement.scrollTop() + this.options.offset
          , offsets = this.offsets
          , targets = this.targets
          , activeTarget = this.activeTarget
          , i

        for (i = offsets.length; i--;) {
          activeTarget != targets[i]
            && scrollTop >= offsets[i]
            && (!offsets[i + 1] || scrollTop <= offsets[i + 1])
            && this.activate( targets[i] )
        }
      }

    , activate: function (target) {
        var active

        this.activeTarget = target

        this.$jbody
          .find(this.selector).parent('.active')
          .removeClass('active')

        active = this.$jbody
          .find(this.selector + '[href="' + target + '"]')
          .parent('li')
          .addClass('active')

        if ( active.parent('.dropdown-menu') )  {
          active.closest('li.dropdown').addClass('active')
        }
      }

  }


 /* SCROLLSPY PLUGIN DEFINITION
  * =========================== */

  $j.fn.scrollspy = function ( option ) {
    return this.each(function () {
      var $jthis = $j(this)
        , data = $jthis.data('scrollspy')
        , options = typeof option == 'object' && option
      if (!data) $jthis.data('scrollspy', (data = new ScrollSpy(this, options)))
      if (typeof option == 'string') data[option]()
    })
  }

  $j.fn.scrollspy.Constructor = ScrollSpy

  $j.fn.scrollspy.defaults = {
    offset: 10
  }


 /* SCROLLSPY DATA-API
  * ================== */

  $j(function () {
    $j('[data-spy="scroll"]').each(function () {
      var $jspy = $j(this)
      $jspy.scrollspy($jspy.data())
    })
  })

}( window.jQuery );