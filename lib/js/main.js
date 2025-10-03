var $j = jQuery.noConflict();
$j(document).ready(function(){
	$j.datepicker.regional['es'] = {
		closeText: 'Cerrar',
		prevText: '&#x3c;Ant',
		nextText: 'Sig&#x3e;',
		currentText: 'Hoy',
		monthNames: ['Enero','Febrero','Marzo','Abril','Mayo','Junio',
		'Julio','Agosto','Septiembre','Octubre','Noviembre','Diciembre'],
		monthNamesShort: ['Ene','Feb','Mar','Abr','May','Jun',
		'Jul','Ago','Sep','Oct','Nov','Dic'],
		dayNames: ['Domingo','Lunes','Martes','Mi&eacute;rcoles','Jueves','Viernes','S&aacute;bado'],
		dayNamesShort: ['Dom','Lun','Mar','Mi&eacute;','Juv','Vie','S&aacute;b'],
		dayNamesMin: ['Do','Lu','Ma','Mi','Ju','Vi','S&aacute;'],
		weekHeader: 'Sm',
		dateFormat: 'dd/mm/yy',
		firstDay: 1,
		isRTL: false,
		showMonthAfterYear: false,
		yearSuffix: ''
	};
	$j.datepicker.setDefaults($j.datepicker.regional['es']);
	//$j(document).pngFix();
	
	//Datepicker
	$j("input.start_date, input.txtDate").datepicker();
    
    /*$j("input.start_date, input.txtDate").focus(function(){
	   alert('ola');
	});	*/
	//Campos Numericos
	//$j("input.txtNumber").numeric();
	//Acordiones
//	$j("div#accordion").accordion();
	//Botones
	$j("input:submit, input:button").button();
	//Radios y Checkboxs'
	$j("div.dvRadioSet, div.dvCheckBox, span.dvRadioSet, span.dvCheckBox").buttonset();
	//Tabs
	$j("#tabs").tabs();
    
    //alert('ola');
	//Toolbars
	$j("div.toolbar, span.toolbar").addClass("ui-widget-header")
					.addClass("ui-corner-all")
					.css('height', '25px')
					.css('padding', '5px')
					.css('margin', '1px');

	$j('#btnUpload').button();
	
	/* Botones/iconos */
	$j("a.btn-alert").button({icons: {primary: "ui-icon ui-icon-alert"}, text: false});
	$j("a.btn-arrow_1_e").button({icons: {primary: "ui-icon ui-icon-arrow-1-e"}, text: false});
	$j("a.btn-arrow_1_n").button({icons: {primary: "ui-icon ui-icon-arrow-1-n"}, text: false});
	$j("a.btn-arrow_1_ne").button({icons: {primary: "ui-icon ui-icon-arrow-1-ne"}, text: false});
	$j("a.btn-arrow_1_nw").button({icons: {primary: "ui-icon ui-icon-arrow-1-nw"}, text: false});
	$j("a.btn-arrow_1_s").button({icons: {primary: "ui-icon ui-icon-arrow-1-s"}, text: false});
	$j("a.btn-arrow_1_se").button({icons: {primary: "ui-icon ui-icon-arrow-1-se"}, text: false});
	$j("a.btn-arrow_1_sw").button({icons: {primary: "ui-icon ui-icon-arrow-1-sw"}, text: false});
	$j("a.btn-arrow_1_w").button({icons: {primary: "ui-icon ui-icon-arrow-1-w"}, text: false});
	$j("a.btn-arrow_2_e_w").button({icons: {primary: "ui-icon ui-icon-arrow-2-e-w"}, text: false});
	$j("a.btn-arrow_2_n_s").button({icons: {primary: "ui-icon ui-icon-arrow-2-n-s"}, text: false});
	$j("a.btn-arrow_2_ne_sw").button({icons: {primary: "ui-icon ui-icon-arrow-2-ne-sw"}, text: false});
	$j("a.btn-arrow_2_se_nw").button({icons: {primary: "ui-icon ui-icon-arrow-2-se-nw"}, text: false});
	$j("a.btn-arrow_4").button({icons: {primary: "ui-icon ui-icon-arrow-4"}, text: false});
	$j("a.btn-arrow_4_diag").button({icons: {primary: "ui-icon ui-icon-arrow-4-diag"}, text: false});
	$j("a.btn-arrowrefresh_1_e").button({icons: {primary: "ui-icon ui-icon-arrowrefresh-1-e"}, text: false});
	$j("a.btn-arrowrefresh_1_n").button({icons: {primary: "ui-icon ui-icon-arrowrefresh-1-n"}, text: false});
	$j("a.btn-arrowrefresh_1_s").button({icons: {primary: "ui-icon ui-icon-arrowrefresh-1-s"}, text: false});
	$j("a.btn-arrowrefresh_1_w").button({icons: {primary: "ui-icon ui-icon-arrowrefresh-1-w"}, text: false});
	$j("a.btn-arrowreturn_1_e").button({icons: {primary: "ui-icon ui-icon-arrowreturn-1-e"}, text: false});
	$j("a.btn-arrowreturn_1_n").button({icons: {primary: "ui-icon ui-icon-arrowreturn-1-n"}, text: false});
	$j("a.btn-arrowreturn_1_s").button({icons: {primary: "ui-icon ui-icon-arrowreturn-1-s"}, text: false});
	$j("a.btn-arrowreturn_1_w").button({icons: {primary: "ui-icon ui-icon-arrowreturn-1-w"}, text: false});
	$j("a.btn-arrowreturnthick_1_e").button({icons: {primary: "ui-icon ui-icon-arrowreturnthick-1-e"}, text: false});
	$j("a.btn-arrowreturnthick_1_n").button({icons: {primary: "ui-icon ui-icon-arrowreturnthick-1-n"}, text: false});
	$j("a.btn-arrowreturnthick_1_s").button({icons: {primary: "ui-icon ui-icon-arrowreturnthick-1-s"}, text: false});
	$j("a.btn-arrowreturnthick_1_w").button({icons: {primary: "ui-icon ui-icon-arrowreturnthick-1-w"}, text: false});
	$j("a.btn-arrowstop_1_e").button({icons: {primary: "ui-icon ui-icon-arrowstop-1-e"}, text: false});
	$j("a.btn-arrowstop_1_n").button({icons: {primary: "ui-icon ui-icon-arrowstop-1-n"}, text: false});
	$j("a.btn-arrowstop_1_s").button({icons: {primary: "ui-icon ui-icon-arrowstop-1-s"}, text: false});
	$j("a.btn-arrowstop_1_w").button({icons: {primary: "ui-icon ui-icon-arrowstop-1-w"}, text: false});
	$j("a.btn-arrowthick_1_e").button({icons: {primary: "ui-icon ui-icon-arrowthick-1-e"}, text: false});
	$j("a.btn-arrowthick_1_n").button({icons: {primary: "ui-icon ui-icon-arrowthick-1-n"}, text: false});
	$j("a.btn-arrowthick_1_ne").button({icons: {primary: "ui-icon ui-icon-arrowthick-1-ne"}, text: false});
	$j("a.btn-arrowthick_1_nw").button({icons: {primary: "ui-icon ui-icon-arrowthick-1-nw"}, text: false});
	$j("a.btn-arrowthick_1_s").button({icons: {primary: "ui-icon ui-icon-arrowthick-1-s"}, text: false});
	$j("a.btn-arrowthick_1_se").button({icons: {primary: "ui-icon ui-icon-arrowthick-1-se"}, text: false});
	$j("a.btn-arrowthick_1_sw").button({icons: {primary: "ui-icon ui-icon-arrowthick-1-sw"}, text: false});
	$j("a.btn-arrowthick_1_w").button({icons: {primary: "ui-icon ui-icon-arrowthick-1-w"}, text: false});
	$j("a.btn-arrowthick_2_e_w").button({icons: {primary: "ui-icon ui-icon-arrowthick-2-e-w"}, text: false});
	$j("a.btn-arrowthick_2_n_s").button({icons: {primary: "ui-icon ui-icon-arrowthick-2-n-s"}, text: false});
	$j("a.btn-arrowthick_2_ne_sw").button({icons: {primary: "ui-icon ui-icon-arrowthick-2-ne-sw"}, text: false});
	$j("a.btn-arrowthick_2_se_nw").button({icons: {primary: "ui-icon ui-icon-arrowthick-2-se-nw"}, text: false});
	$j("a.btn-arrowthickstop_1_e").button({icons: {primary: "ui-icon ui-icon-arrowthickstop-1-e"}, text: false});
	$j("a.btn-arrowthickstop_1_n").button({icons: {primary: "ui-icon ui-icon-arrowthickstop-1-n"}, text: false});
	$j("a.btn-arrowthickstop_1_s").button({icons: {primary: "ui-icon ui-icon-arrowthickstop-1-s"}, text: false});
	$j("a.btn-arrowthickstop_1_w").button({icons: {primary: "ui-icon ui-icon-arrowthickstop-1-w"}, text: false});
	$j("a.btn-battery_0").button({icons: {primary: "ui-icon ui-icon-battery-0"}, text: false});
	$j("a.btn-battery_1").button({icons: {primary: "ui-icon ui-icon-battery-1"}, text: false});
	$j("a.btn-battery_2").button({icons: {primary: "ui-icon ui-icon-battery-2"}, text: false});
	$j("a.btn-battery_3").button({icons: {primary: "ui-icon ui-icon-battery-3"}, text: false});
	$j("a.btn-bookmark").button({icons: {primary: "ui-icon ui-icon-bookmark"}, text: false});
	$j("a.btn-bullet").button({icons: {primary: "ui-icon ui-icon-bullet"}, text: false});
	$j("a.btn-calculator").button({icons: {primary: "ui-icon ui-icon-calculator"}, text: false});
	$j("a.btn-calendar").button({icons: {primary: "ui-icon ui-icon-calendar"}, text: false});
	$j("a.btn-cancel").button({icons: {primary: "ui-icon ui-icon-cancel"}, text: false});
	$j("a.btn-carat_1_e").button({icons: {primary: "ui-icon ui-icon-carat-1-e"}, text: false});
	$j("a.btn-carat_1_n").button({icons: {primary: "ui-icon ui-icon-carat-1-n"}, text: false});
	$j("a.btn-carat_1_ne").button({icons: {primary: "ui-icon ui-icon-carat-1-ne"}, text: false});
	$j("a.btn-carat_1_nw").button({icons: {primary: "ui-icon ui-icon-carat-1-nw"}, text: false});
	$j("a.btn-carat_1_s").button({icons: {primary: "ui-icon ui-icon-carat-1-s"}, text: false});
	$j("a.btn-carat_1_se").button({icons: {primary: "ui-icon ui-icon-carat-1-se"}, text: false});
	$j("a.btn-carat_1_sw").button({icons: {primary: "ui-icon ui-icon-carat-1-sw"}, text: false});
	$j("a.btn-carat_1_w").button({icons: {primary: "ui-icon ui-icon-carat-1-w"}, text: false});
	$j("a.btn-carat_2_e_w").button({icons: {primary: "ui-icon ui-icon-carat-2-e-w"}, text: false});
	$j("a.btn-carat_2_n_s").button({icons: {primary: "ui-icon ui-icon-carat-2-n-s"}, text: false});
	$j("a.btn-cart").button({icons: {primary: "ui-icon ui-icon-cart"}, text: false});
	$j("a.btn-check").button({icons: {primary: "ui-icon ui-icon-check"}, text: false});
	$j("a.btn-circle_arrow_e").button({icons: {primary: "ui-icon ui-icon-circle-arrow-e"}, text: false});
	$j("a.btn-circle_arrow_n").button({icons: {primary: "ui-icon ui-icon-circle-arrow-n"}, text: false});
	$j("a.btn-circle_arrow_s").button({icons: {primary: "ui-icon ui-icon-circle-arrow-s"}, text: false});
	$j("a.btn-circle_arrow_w").button({icons: {primary: "ui-icon ui-icon-circle-arrow-w"}, text: false});
	$j("a.btn-circle_check").button({icons: {primary: "ui-icon ui-icon-circle-check"}, text: false});
	$j("a.btn-circle_close").button({icons: {primary: "ui-icon ui-icon-circle-close"}, text: false});
	$j("a.btn-circle_minus").button({icons: {primary: "ui-icon ui-icon-circle-minus"}, text: false});
	$j("a.btn-circle_plus").button({icons: {primary: "ui-icon ui-icon-circle-plus"}, text: false});
	$j("a.btn-circle_triangle_e").button({icons: {primary: "ui-icon ui-icon-circle-triangle-e"}, text: false});
	$j("a.btn-circle_triangle_n").button({icons: {primary: "ui-icon ui-icon-circle-triangle-n"}, text: false});
	$j("a.btn-circle_triangle_s").button({icons: {primary: "ui-icon ui-icon-circle-triangle-s"}, text: false});
	$j("a.btn-circle_triangle_w").button({icons: {primary: "ui-icon ui-icon-circle-triangle-w"}, text: false});
	$j("a.btn-circle_zoomin").button({icons: {primary: "ui-icon ui-icon-circle-zoomin"}, text: false});
	$j("a.btn-circle_zoomout").button({icons: {primary: "ui-icon ui-icon-circle-zoomout"}, text: false});
	$j("a.btn-circlesmall_close").button({icons: {primary: "ui-icon ui-icon-circlesmall-close"}, text: false});
	$j("a.btn-circlesmall_minus").button({icons: {primary: "ui-icon ui-icon-circlesmall-minus"}, text: false});
	$j("a.btn-circlesmall_plus").button({icons: {primary: "ui-icon ui-icon-circlesmall-plus"}, text: false});
	$j("a.btn-clipboard").button({icons: {primary: "ui-icon ui-icon-clipboard"}, text: false});
	$j("a.btn-clock").button({icons: {primary: "ui-icon ui-icon-clock"}, text: false});
	$j("a.btn-close").button({icons: {primary: "ui-icon ui-icon-close"}, text: false});
	$j("a.btn-closethick").button({icons: {primary: "ui-icon ui-icon-closethick"}, text: false});
	$j("a.btn-comment").button({icons: {primary: "ui-icon ui-icon-comment"}, text: false});
	$j("a.btn-contact").button({icons: {primary: "ui-icon ui-icon-contact"}, text: false});
	$j("a.btn-copy").button({icons: {primary: "ui-icon ui-icon-copy"}, text: false});
	$j("a.btn-disk").button({icons: {primary: "ui-icon ui-icon-disk"}, text: false});
	$j("a.btn-document").button({icons: {primary: "ui-icon ui-icon-document"}, text: false});
	$j("a.btn-document_b").button({icons: {primary: "ui-icon ui-icon-document-b"}, text: false});
	$j("a.btn-eject").button({icons: {primary: "ui-icon ui-icon-eject"}, text: false});
	$j("a.btn-extlink").button({icons: {primary: "ui-icon ui-icon-extlink"}, text: false});
	$j("a.btn-flag").button({icons: {primary: "ui-icon ui-icon-flag"}, text: false});
	$j("a.btn-folder_collapsed").button({icons: {primary: "ui-icon ui-icon-folder-collapsed"}, text: false});
	$j("a.btn-folder_open").button({icons: {primary: "ui-icon ui-icon-folder-open"}, text: false});
	$j("a.btn-gear").button({icons: {primary: "ui-icon ui-icon-gear"}, text: false});
	$j("a.btn-grip_diagonal_se").button({icons: {primary: "ui-icon ui-icon-grip-diagonal-se"}, text: false});
	$j("a.btn-grip_dotted_horizontal").button({icons: {primary: "ui-icon ui-icon-grip-dotted-horizontal"}, text: false});
	$j("a.btn-grip_dotted_vertical").button({icons: {primary: "ui-icon ui-icon-grip-dotted-vertical"}, text: false});
	$j("a.btn-grip_solid_horizontal").button({icons: {primary: "ui-icon ui-icon-grip-solid-horizontal"}, text: false});
	$j("a.btn-grip_solid_vertical").button({icons: {primary: "ui-icon ui-icon-grip-solid-vertical"}, text: false});
	$j("a.btn-gripsmall_diagonal_se").button({icons: {primary: "ui-icon ui-icon-gripsmall-diagonal-se"}, text: false});
	$j("a.btn-heart").button({icons: {primary: "ui-icon ui-icon-heart"}, text: false});
	$j("a.btn-help").button({icons: {primary: "ui-icon ui-icon-help"}, text: false});
	$j("a.btn-home").button({icons: {primary: "ui-icon ui-icon-home"}, text: false});
	$j("a.btn-image").button({icons: {primary: "ui-icon ui-icon-image"}, text: false});
	$j("a.btn-info").button({icons: {primary: "ui-icon ui-icon-info"}, text: false});
	$j("a.btn-key").button({icons: {primary: "ui-icon ui-icon-key"}, text: false});
	$j("a.btn-lightbulb").button({icons: {primary: "ui-icon ui-icon-lightbulb"}, text: false});
	$j("a.btn-link").button({icons: {primary: "ui-icon ui-icon-link"}, text: false});
	$j("a.btn-locked").button({icons: {primary: "ui-icon ui-icon-locked"}, text: false});
	$j("a.btn-mail_closed").button({icons: {primary: "ui-icon ui-icon-mail-closed"}, text: false});
	$j("a.btn-mail_open").button({icons: {primary: "ui-icon ui-icon-mail-open"}, text: false});
	$j("a.btn-minus").button({icons: {primary: "ui-icon ui-icon-minus"}, text: false});
	$j("a.btn-minusthick").button({icons: {primary: "ui-icon ui-icon-minusthick"}, text: false});
	$j("a.btn-newwin").button({icons: {primary: "ui-icon ui-icon-newwin"}, text: false});
	$j("a.btn-note").button({icons: {primary: "ui-icon ui-icon-note"}, text: false});
	$j("a.btn-notice").button({icons: {primary: "ui-icon ui-icon-notice"}, text: false});
	$j("a.btn-pause").button({icons: {primary: "ui-icon ui-icon-pause"}, text: false});
	$j("a.btn-pencil").button({icons: {primary: "ui-icon ui-icon-pencil"}, text: false});
	$j("a.btn-person").button({icons: {primary: "ui-icon ui-icon-person"}, text: false});
	$j("a.btn-pin_s").button({icons: {primary: "ui-icon ui-icon-pin-s"}, text: false});
	$j("a.btn-pin_w").button({icons: {primary: "ui-icon ui-icon-pin-w"}, text: false});
	$j("a.btn-play").button({icons: {primary: "ui-icon ui-icon-play"}, text: false});
	$j("a.btn-plus").button({icons: {primary: "ui-icon ui-icon-plus"}, text: false});
	$j("a.btn-plusthick").button({icons: {primary: "ui-icon ui-icon-plusthick"}, text: false});
	$j("a.btn-power").button({icons: {primary: "ui-icon ui-icon-power"}, text: false});
	$j("a.btn-print").button({icons: {primary: "ui-icon ui-icon-print"}, text: false});
	$j("a.btn-radio_off").button({icons: {primary: "ui-icon ui-icon-radio-off"}, text: false});
	$j("a.btn-radio_on").button({icons: {primary: "ui-icon ui-icon-radio-on"}, text: false});
	$j("a.btn-refresh").button({icons: {primary: "ui-icon ui-icon-refresh"}, text: false});
	$j("a.btn-scissors").button({icons: {primary: "ui-icon ui-icon-scissors"}, text: false});
	$j("a.btn-script").button({icons: {primary: "ui-icon ui-icon-script"}, text: false});
	$j("a.btn-search").button({icons: {primary: "ui-icon ui-icon-search"}, text: false});
	$j("a.btn-seek_end").button({icons: {primary: "ui-icon ui-icon-seek-end"}, text: false});
	$j("a.btn-seek_first").button({icons: {primary: "ui-icon ui-icon-seek-first"}, text: false});
	$j("a.btn-seek_next").button({icons: {primary: "ui-icon ui-icon-seek-next"}, text: false});
	$j("a.btn-seek_prev").button({icons: {primary: "ui-icon ui-icon-seek-prev"}, text: false});
	$j("a.btn-seek_start").button({icons: {primary: "ui-icon ui-icon-seek-start"}, text: false});
	$j("a.btn-shuffle").button({icons: {primary: "ui-icon ui-icon-shuffle"}, text: false});
	$j("a.btn-signal").button({icons: {primary: "ui-icon ui-icon-signal"}, text: false});
	$j("a.btn-signal_diag").button({icons: {primary: "ui-icon ui-icon-signal-diag"}, text: false});
	$j("a.btn-squaresmall_close").button({icons: {primary: "ui-icon ui-icon-squaresmall-close"}, text: false});
	$j("a.btn-squaresmall_minus").button({icons: {primary: "ui-icon ui-icon-squaresmall-minus"}, text: false});
	$j("a.btn-squaresmall_plus").button({icons: {primary: "ui-icon ui-icon-squaresmall-plus"}, text: false});
	$j("a.btn-star").button({icons: {primary: "ui-icon ui-icon-star"}, text: false});
	$j("a.btn-stop").button({icons: {primary: "ui-icon ui-icon-stop"}, text: false});
	$j("a.btn-suitcase").button({icons: {primary: "ui-icon ui-icon-suitcase"}, text: false});
	$j("a.btn-tag").button({icons: {primary: "ui-icon ui-icon-tag"}, text: false});
	$j("a.btn-transfer_e_w").button({icons: {primary: "ui-icon ui-icon-transfer-e-w"}, text: false});
	$j("a.btn-transferthick_e_w").button({icons: {primary: "ui-icon ui-icon-transferthick-e-w"}, text: false});
	$j("a.btn-trash").button({icons: {primary: "ui-icon ui-icon-trash"}, text: false});
	$j("a.btn-triangle_1_e").button({icons: {primary: "ui-icon ui-icon-triangle-1-e"}, text: false});
	$j("a.btn-triangle_1_n").button({icons: {primary: "ui-icon ui-icon-triangle-1-n"}, text: false});
	$j("a.btn-triangle_1_ne").button({icons: {primary: "ui-icon ui-icon-triangle-1-ne"}, text: false});
	$j("a.btn-triangle_1_nw").button({icons: {primary: "ui-icon ui-icon-triangle-1-nw"}, text: false});
	$j("a.btn-triangle_1_s").button({icons: {primary: "ui-icon ui-icon-triangle-1-s"}, text: false});
	$j("a.btn-triangle_1_se").button({icons: {primary: "ui-icon ui-icon-triangle-1-se"}, text: false});
	$j("a.btn-triangle_1_sw").button({icons: {primary: "ui-icon ui-icon-triangle-1-sw"}, text: false});
	$j("a.btn-triangle_1_w").button({icons: {primary: "ui-icon ui-icon-triangle-1-w"}, text: false});
	$j("a.btn-triangle_2_e_w").button({icons: {primary: "ui-icon ui-icon-triangle-2-e-w"}, text: false});
	$j("a.btn-triangle_2_n_s").button({icons: {primary: "ui-icon ui-icon-triangle-2-n-s"}, text: false});
	$j("a.btn-unlocked").button({icons: {primary: "ui-icon ui-icon-unlocked"}, text: false});
	$j("a.btn-video").button({icons: {primary: "ui-icon ui-icon-video"}, text: false});
	$j("a.btn-volume_off").button({icons: {primary: "ui-icon ui-icon-volume-off"}, text: false});
	$j("a.btn-volume_on").button({icons: {primary: "ui-icon ui-icon-volume-on"}, text: false});
	$j("a.btn-wrench").button({icons: {primary: "ui-icon ui-icon-wrench"}, text: false});
	$j("a.btn-zoomin").button({icons: {primary: "ui-icon ui-icon-zoomin"}, text: false});
	$j("a.btn-zoomout").button({icons: {primary: "ui-icon ui-icon-zoomout"}, text: false});
	$j("a.btn-excel").button({icons: {primary: "ui-icon icon-excel"}, text: false});
    
    $j('#dialog').dialog({
		autoOpen: false,
        width: 820,
        modal: true,
        title :"Generar Comprobantes",
        position: 'center',
		buttons: {
			"SI": function() {
				
                $j("#tabsIndex").val('#ultimo');
                 //alert('GenerarComprobante');
                 $j("#frm").submit();
			}, 
			"NO": function() { 
                $j(this).dialog("close"); 
			} 
		}
	});
    
    $j("#btGuardar").click(function(){
        $j("#pTextDialog").text('Esta seguro de generar todos los comprobantes seleccionados?'); 
        $j('#dialog').dialog('open');
        return false;
    });
    
    $j("#btBuscar").click(function(){
        var Variable = $j("#cbxVariable").val();
        if(Variable!='0'){
            $j("#frm").submit();
        }else{
            alert('Debe seleccionar una variable para buscar!');
        }
        
    });
    
    $j("#btProceso").click(function(){
        var Variable = $j("#cbxVariable").val();
        if(Variable!='0'){
            $j("#pTextDialog").text('Esta seguro de iniciar el proceso de contabilizacion automatica?'); 
            $j('#dialog').dialog('open');
            return false;
        }else{
            alert('Debe seleccionar una variable para buscar!');
        }
       
    });
    
});

function seleccionar_todo(){
   for (i=0;i<document.frm.elements.length;i++)
      if(document.frm.elements[i].type == "checkbox")
         document.frm.elements[i].checked=1
}

function deseleccionar_todo(){
   for (i=0;i<document.frm.elements.length;i++)
      if(document.frm.elements[i].type == "checkbox")
         document.frm.elements[i].checked=0
}