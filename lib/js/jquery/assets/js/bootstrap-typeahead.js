/* =============================================================
 * bootstrap-typeahead.js v2.0.1
 * http://twitter.github.com/bootstrap/javascript.html#typeahead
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
 * ============================================================ */
var $j = jQuery.noConflict();

!function( $j ){

  "use strict"

  var Typeahead = function ( element, options ) {
    this.$jelement = $j(element)
    this.options = $j.extend({}, $j.fn.typeahead.defaults, options)
    this.matcher = this.options.matcher || this.matcher
    this.sorter = this.options.sorter || this.sorter
    this.highlighter = this.options.highlighter || this.highlighter
    this.$jmenu = $j(this.options.menu).appendTo('body')
    this.source = this.options.source
    this.shown = false
    this.listen()
  }

  Typeahead.prototype = {

    constructor: Typeahead

  , select: function () {
      var val = this.$jmenu.find('.active').attr('data-value')
      this.$jelement.val(val)
      return this.hide()
    }

  , show: function () {
      var pos = $j.extend({}, this.$jelement.offset(), {
        height: this.$jelement[0].offsetHeight
      })

      this.$jmenu.css({
        top: pos.top + pos.height
      , left: pos.left
      })

      this.$jmenu.show()
      this.shown = true
      return this
    }

  , hide: function () {
      this.$jmenu.hide()
      this.shown = false
      return this
    }

  , lookup: function (event) {
      var that = this
        , items
        , q

      this.query = this.$jelement.val()

      if (!this.query) {
        return this.shown ? this.hide() : this
      }

      items = $j.grep(this.source, function (item) {
        if (that.matcher(item)) return item
      })

      items = this.sorter(items)

      if (!items.length) {
        return this.shown ? this.hide() : this
      }

      return this.render(items.slice(0, this.options.items)).show()
    }

  , matcher: function (item) {
      return ~item.toLowerCase().indexOf(this.query.toLowerCase())
    }

  , sorter: function (items) {
      var beginswith = []
        , caseSensitive = []
        , caseInsensitive = []
        , item

      while (item = items.shift()) {
        if (!item.toLowerCase().indexOf(this.query.toLowerCase())) beginswith.push(item)
        else if (~item.indexOf(this.query)) caseSensitive.push(item)
        else caseInsensitive.push(item)
      }

      return beginswith.concat(caseSensitive, caseInsensitive)
    }

  , highlighter: function (item) {
      return item.replace(new RegExp('(' + this.query + ')', 'ig'), function ($j1, match) {
        return '<strong>' + match + '</strong>'
      })
    }

  , render: function (items) {
      var that = this

      items = $j(items).map(function (i, item) {
        i = $j(that.options.item).attr('data-value', item)
        i.find('a').html(that.highlighter(item))
        return i[0]
      })

      items.first().addClass('active')
      this.$jmenu.html(items)
      return this
    }

  , next: function (event) {
      var active = this.$jmenu.find('.active').removeClass('active')
        , next = active.next()

      if (!next.length) {
        next = $j(this.$jmenu.find('li')[0])
      }

      next.addClass('active')
    }

  , prev: function (event) {
      var active = this.$jmenu.find('.active').removeClass('active')
        , prev = active.prev()

      if (!prev.length) {
        prev = this.$jmenu.find('li').last()
      }

      prev.addClass('active')
    }

  , listen: function () {
      this.$jelement
        .on('blur',     $j.proxy(this.blur, this))
        .on('keypress', $j.proxy(this.keypress, this))
        .on('keyup',    $j.proxy(this.keyup, this))

      if ($j.browser.webkit || $j.browser.msie) {
        this.$jelement.on('keydown', $j.proxy(this.keypress, this))
      }

      this.$jmenu
        .on('click', $j.proxy(this.click, this))
        .on('mouseenter', 'li', $j.proxy(this.mouseenter, this))
    }

  , keyup: function (e) {
      e.stopPropagation()
      e.preventDefault()

      switch(e.keyCode) {
        case 40: // down arrow
        case 38: // up arrow
          break

        case 9: // tab
        case 13: // enter
          if (!this.shown) return
          this.select()
          break

        case 27: // escape
          this.hide()
          break

        default:
          this.lookup()
      }

  }

  , keypress: function (e) {
      e.stopPropagation()
      if (!this.shown) return

      switch(e.keyCode) {
        case 9: // tab
        case 13: // enter
        case 27: // escape
          e.preventDefault()
          break

        case 38: // up arrow
          e.preventDefault()
          this.prev()
          break

        case 40: // down arrow
          e.preventDefault()
          this.next()
          break
      }
    }

  , blur: function (e) {
      var that = this
      e.stopPropagation()
      e.preventDefault()
      setTimeout(function () { that.hide() }, 150)
    }

  , click: function (e) {
      e.stopPropagation()
      e.preventDefault()
      this.select()
    }

  , mouseenter: function (e) {
      this.$jmenu.find('.active').removeClass('active')
      $j(e.currentTarget).addClass('active')
    }

  }


  /* TYPEAHEAD PLUGIN DEFINITION
   * =========================== */

  $j.fn.typeahead = function ( option ) {
    return this.each(function () {
      var $jthis = $j(this)
        , data = $jthis.data('typeahead')
        , options = typeof option == 'object' && option
      if (!data) $jthis.data('typeahead', (data = new Typeahead(this, options)))
      if (typeof option == 'string') data[option]()
    })
  }

  $j.fn.typeahead.defaults = {
    source: []
  , items: 8
  , menu: '<ul class="typeahead dropdown-menu"></ul>'
  , item: '<li><a href="#"></a></li>'
  }

  $j.fn.typeahead.Constructor = Typeahead


 /* TYPEAHEAD DATA-API
  * ================== */

  $j(function () {
    $j('body').on('focus.typeahead.data-api', '[data-provide="typeahead"]', function (e) {
      var $jthis = $j(this)
      if ($jthis.data('typeahead')) return
      e.preventDefault()
      $jthis.typeahead($jthis.data())
    })
  })

}( window.jQuery );