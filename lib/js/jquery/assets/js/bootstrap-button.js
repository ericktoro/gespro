/* ============================================================
 * bootstrap-button.js v2.0.1
 * http://twitter.github.com/bootstrap/javascript.html#buttons
 * ============================================================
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
 * ============================================================ */
var $j = jQuery.noConflict();

!function( $j ){

  "use strict"

 /* BUTTON PUBLIC CLASS DEFINITION
  * ============================== */

  var Button = function ( element, options ) {
    this.$jelement = $j(element)
    this.options = $j.extend({}, $j.fn.button.defaults, options)
  }

  Button.prototype = {

      constructor: Button

    , setState: function ( state ) {
        var d = 'disabled'
          , $jel = this.$jelement
          , data = $jel.data()
          , val = $jel.is('input') ? 'val' : 'html'

        state = state + 'Text'
        data.resetText || $jel.data('resetText', $jel[val]())

        $jel[val](data[state] || this.options[state])

        // push to event loop to allow forms to submit
        setTimeout(function () {
          state == 'loadingText' ?
            $jel.addClass(d).attr(d, d) :
            $jel.removeClass(d).removeAttr(d)
        }, 0)
      }

    , toggle: function () {
        var $jparent = this.$jelement.parent('[data-toggle="buttons-radio"]')

        $jparent && $jparent
          .find('.active')
          .removeClass('active')

        this.$jelement.toggleClass('active')
      }

  }


 /* BUTTON PLUGIN DEFINITION
  * ======================== */

  $j.fn.button = function ( option ) {
    return this.each(function () {
      var $jthis = $j(this)
        , data = $jthis.data('button')
        , options = typeof option == 'object' && option
      if (!data) $jthis.data('button', (data = new Button(this, options)))
      if (option == 'toggle') data.toggle()
      else if (option) data.setState(option)
    })
  }

  $j.fn.button.defaults = {
    loadingText: 'loading...'
  }

  $j.fn.button.Constructor = Button


 /* BUTTON DATA-API
  * =============== */

  $j(function () {
    $j('body').on('click.button.data-api', '[data-toggle^=button]', function ( e ) {
      var $jbtn = $j(e.target)
      if (!$jbtn.hasClass('btn')) $jbtn = $jbtn.closest('.btn')
      $jbtn.button('toggle')
    })
  })

}( window.jQuery );