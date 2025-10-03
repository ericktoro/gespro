/* ==========================================================
 * bootstrap-carousel.js v2.0.1
 * http://twitter.github.com/bootstrap/javascript.html#carousel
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

 /* CAROUSEL CLASS DEFINITION
  * ========================= */

  var Carousel = function (element, options) {
    this.$jelement = $j(element)
    this.options = $j.extend({}, $j.fn.carousel.defaults, options)
    this.options.slide && this.slide(this.options.slide)
  }

  Carousel.prototype = {

    cycle: function () {
      this.interval = setInterval($j.proxy(this.next, this), this.options.interval)
      return this
    }

  , to: function (pos) {
      var $jactive = this.$jelement.find('.active')
        , children = $jactive.parent().children()
        , activePos = children.index($jactive)
        , that = this

      if (pos > (children.length - 1) || pos < 0) return

      if (this.sliding) {
        return this.$jelement.one('slid', function () {
          that.to(pos)
        })
      }

      if (activePos == pos) {
        return this.pause().cycle()
      }

      return this.slide(pos > activePos ? 'next' : 'prev', $j(children[pos]))
    }

  , pause: function () {
      clearInterval(this.interval)
      this.interval = null
      return this
    }

  , next: function () {
      if (this.sliding) return
      return this.slide('next')
    }

  , prev: function () {
      if (this.sliding) return
      return this.slide('prev')
    }

  , slide: function (type, next) {
      var $jactive = this.$jelement.find('.active')
        , $jnext = next || $jactive[type]()
        , isCycling = this.interval
        , direction = type == 'next' ? 'left' : 'right'
        , fallback  = type == 'next' ? 'first' : 'last'
        , that = this

      if (!$jnext.length) return

      this.sliding = true

      isCycling && this.pause()

      $jnext = $jnext.length ? $jnext : this.$jelement.find('.item')[fallback]()

      if (!$j.support.transition && this.$jelement.hasClass('slide')) {
        this.$jelement.trigger('slide')
        $jactive.removeClass('active')
        $jnext.addClass('active')
        this.sliding = false
        this.$jelement.trigger('slid')
      } else {
        $jnext.addClass(type)
        $jnext[0].offsetWidth // force reflow
        $jactive.addClass(direction)
        $jnext.addClass(direction)
        this.$jelement.trigger('slide')
        this.$jelement.one($j.support.transition.end, function () {
          $jnext.removeClass([type, direction].join(' ')).addClass('active')
          $jactive.removeClass(['active', direction].join(' '))
          that.sliding = false
          setTimeout(function () { that.$jelement.trigger('slid') }, 0)
        })
      }

      isCycling && this.cycle()

      return this
    }

  }


 /* CAROUSEL PLUGIN DEFINITION
  * ========================== */

  $j.fn.carousel = function ( option ) {
    return this.each(function () {
      var $jthis = $j(this)
        , data = $jthis.data('carousel')
        , options = typeof option == 'object' && option
      if (!data) $jthis.data('carousel', (data = new Carousel(this, options)))
      if (typeof option == 'number') data.to(option)
      else if (typeof option == 'string' || (option = options.slide)) data[option]()
      else data.cycle()
    })
  }

  $j.fn.carousel.defaults = {
    interval: 5000
  }

  $j.fn.carousel.Constructor = Carousel


 /* CAROUSEL DATA-API
  * ================= */

  $j(function () {
    $j('body').on('click.carousel.data-api', '[data-slide]', function ( e ) {
      var $jthis = $j(this), href
        , $jtarget = $j($jthis.attr('data-target') || (href = $jthis.attr('href')) && href.replace(/.*(?=#[^\s]+$j)/, '')) //strip for ie7
        , options = !$jtarget.data('modal') && $j.extend({}, $jtarget.data(), $jthis.data())
      $jtarget.carousel(options)
      e.preventDefault()
    })
  })

}( window.jQuery );