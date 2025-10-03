// NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT
// IT'S ALL JUST JUNK FOR OUR DOCS!
// ++++++++++++++++++++++++++++++++++++++++++
var $j = jQuery.noConflict();

!function ($j) {

  $j(function(){

    // Disable certain links in docs
    $j('section [href^=#]').click(function (e) {
      e.preventDefault()
    })

    // make code pretty
    window.prettyPrint && prettyPrint()

    // add-ons
    $j('.add-on :checkbox').on('click', function () {
      var $jthis = $j(this)
        , method = $jthis.attr('checked') ? 'addClass' : 'removeClass'
      $j(this).parents('.add-on')[method]('active')
    })

    // position static twipsies for components page
    if ($j(".twipsies a").length) {
      $j(window).on('load resize', function () {
        $j(".twipsies a").each(function () {
          $j(this)
            .tooltip({
              placement: $j(this).attr('title')
            , trigger: 'manual'
            })
            .tooltip('show')
          })
      })
    }

    // add tipsies to grid for scaffolding
    if ($j('#grid-system').length) {
      $j('#grid-system').tooltip({
          selector: '.show-grid > div'
        , title: function () { return $j(this).width() + 'px' }
      })
    }

    // fix sub nav on scroll
    var $jwin = $j(window)
      , $jnav = $j('.subnav')
      , navTop = $j('.subnav').length && $j('.subnav').offset().top - 40
      , isFixed = 0

    processScroll()

    $jwin.on('scroll', processScroll)

    function processScroll() {
      var i, scrollTop = $jwin.scrollTop()
      if (scrollTop >= navTop && !isFixed) {
        isFixed = 1
        $jnav.addClass('subnav-fixed')
      } else if (scrollTop <= navTop && isFixed) {
        isFixed = 0
        $jnav.removeClass('subnav-fixed')
      }
    }

    // tooltip demo
    $j('.tooltip-demo.well').tooltip({
      selector: "a[rel=tooltip]"
    })

    $j('.tooltip-test').tooltip()
    $j('.popover-test').popover()

    // popover demo
    $j("a[rel=popover]")
      .popover()
      .click(function(e) {
        e.preventDefault()
      })

    // button state demo
    $j('#fat-btn')
      .click(function () {
        var btn = $j(this)
        btn.button('loading')
        setTimeout(function () {
          btn.button('reset')
        }, 3000)
      })

    // carousel demo
    $j('#myCarousel').carousel()

    // javascript build logic
    var inputsComponent = $j("#components.download input")
      , inputsPlugin = $j("#plugins.download input")
      , inputsVariables = $j("#variables.download input")

    // toggle all plugin checkboxes
    $j('#components.download .toggle-all').on('click', function (e) {
      e.preventDefault()
      inputsComponent.attr('checked', !inputsComponent.is(':checked'))
    })

    $j('#plugins.download .toggle-all').on('click', function (e) {
      e.preventDefault()
      inputsPlugin.attr('checked', !inputsPlugin.is(':checked'))
    })

    $j('#variables.download .toggle-all').on('click', function (e) {
      e.preventDefault()
      inputsVariables.val('')
    })

    // request built javascript
    $j('.download-btn').on('click', function () {

      var css = $j("#components.download input:checked")
            .map(function () { return this.value })
            .toArray()
        , js = $j("#plugins.download input:checked")
            .map(function () { return this.value })
            .toArray()
        , vars = {}
        , img = ['glyphicons-halflings.png', 'glyphicons-halflings-white.png']

    $j("#variables.download input")
      .each(function () {
        $j(this).val() && (vars[ $j(this).prev().text() ] = $j(this).val())
      })

      $j.ajax({
        type: 'POST'
      , url: 'http://bootstrap.herokuapp.com'
      , dataType: 'jsonpi'
      , params: {
          js: js
        , css: css
        , vars: vars
        , img: img
      }
      })
    })

  })

// Modified from the original jsonpi https://github.com/benvinegar/jquery-jsonpi
$j.ajaxTransport('jsonpi', function(opts, originalOptions, jqXHR) {
  var url = opts.url;

  return {
    send: function(_, completeCallback) {
      var name = 'jQuery_iframe_' + jQuery.now()
        , iframe, form

      iframe = $j('<iframe>')
        .attr('name', name)
        .appendTo('head')

      form = $j('<form>')
        .attr('method', opts.type) // GET or POST
        .attr('action', url)
        .attr('target', name)

      $j.each(opts.params, function(k, v) {

        $j('<input>')
          .attr('type', 'hidden')
          .attr('name', k)
          .attr('value', typeof v == 'string' ? v : JSON.stringify(v))
          .appendTo(form)
      })

      form.appendTo('body').submit()
    }
  }
})

}(window.jQuery)