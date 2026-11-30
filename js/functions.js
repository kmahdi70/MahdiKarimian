function PanelCE(obj) {
    if ($(obj).next().css('display') != 'none') {
        $(obj).next().slideUp('fast');
        $(obj).find('.Panel_Icon').removeClass('fa-folder-open');
        $(obj).find('.Panel_Icon').addClass('fa-folder');
    } else {
        $(obj).next().slideDown('fast');
        $(obj).find('.Panel_Icon').removeClass('fa-folder');
        $(obj).find('.Panel_Icon').addClass('fa-folder-open');
    }
}

function Scroll() {
    $('html, body').animate({
        scrollTop: $("#System_Message").offset().top - 100
    }, 1000);
}

function Tooltip() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    })
}


function ShowResponseAttach(rid) {
    $('#Attach_TB').empty();
    $('#Attach_TB').append("<tr><td colspan='2' class='text-center'><i class='fa fa-hourglass-half fa-lg text-warning'></i> لطفا چند لحظه تأمل بفرمایید</td></tr>");

    setTimeout(function () {
        $.ajax({
            type: "POST",
            url: "get_attach.php",
            data: { response_id: rid },
            success: function (data) {
                $('#Attach_TB').empty();
                var json = $.parseJSON(data);
                $.each(json, function (k, v) {
                    $('#Attach_TB').append("<tr>" +
                        "<td>" + (k + 1) + ".</td>" +
                        "<td class='ltr'>" + v.file + '.' + v.ext + "</td>" +
                        "<td><a target='_blank' href='" + v['name'] + "." + v['ext'] + "'><i class='fa fa-lg fa-save'></i></a></td>" +
                        "</tr>");
                });
            },
        });
    }, 50);
}

function AddAttach() {
    $('#Attach_Div').after("<div class='col-12 col-sm-6 col-md-4 col-lg-3 form-group'><label>&nbsp;</label><input type='file' name='file[]' class='form-control'></div>");
}

function InitEditor(id, template, signature) {
    tinymce.init({
        forced_root_block : false,
        apikey: 'krgfdmq454xdahjpfa16awpwf3eh5lo0s1v28xc69wivscli',
        selector: '#' + id,
        directionality: 'rtl',
        language: 'fa',
        placeholder: 'متن نامه ...',
        preview_styles: 'font-size color',
        insertdatetime_element: true,
        plugins: 'insertdatetime print preview paste importcss searchreplace autolink save directionality code fullscreen link table charmap hr nonbreaking insertdatetime advlist lists wordcount textpattern noneditable quickbars emoticons autosave',
        imagetools_cors_hosts: ['picsum.photos'],
        menubar: 'file edit view insert format table',
        menu: {
            file: { title: 'File', items: 'newdocument restoredraft | preview | print ' },
            edit: { title: 'Edit', items: 'undo redo | cut copy paste | selectall | searchreplace' },
            view: { title: 'View', items: 'code wordcount | charmap emoticons | fullscreen' },
            insert: {
                title: 'Insert',
                items: 'link codesample inserttable | hr | pagebreak nonbreaking anchor toc'
            },
            format: {
                title: 'Format',
                items: 'bold italic underline strikethrough superscript subscript codeformat | formats blockformats fontsizes align lineheight | forecolor backcolor | removeformat'
            },
            table: { title: 'Table', items: 'inserttable | cell row column | tableprops deletetable' },
        },
        toolbar: 'code | undo redo | bold italic underline strikethrough | fontsizeselect formatselect | alignleft aligncenter alignright alignjustify |  ltr rtl |outdent indent | numlist bullist | table charmap emoticons link |forecolor backcolor removeformat | fullscreen print |insertdate ',
        setup: function (editor) {

            var toTimeHtml = function (date) {
                return '<time datetime="' + date.toString() + '">' + date.toDateString() + '</time>';
            };

            var toTimeHtml = function (date) {
                var FaDate = JDate(date.toDateString());
                return '<span>' + En2Fa(FaDate[0]) + '</span>';
            };

            editor.ui.registry.addButton('insertdate', {
                icon: 'insert-time',
                tooltip: 'افزودن تاریخ جاری',
                disabled: true,
                onAction: function (_) {
                    editor.insertContent(toTimeHtml(new Date()));
                },
                onSetup: function (buttonApi) {
                    var editorEventCallback = function (eventApi) {
                        buttonApi.setDisabled(eventApi.element.nodeName.toLowerCase() === 'time');
                    };
                    editor.on('NodeChange', editorEventCallback);

                    /* onSetup should always return the unbind handlers */
                    return function (buttonApi) {
                        editor.off('NodeChange', editorEventCallback);
                    };
                }
            });
        },
        toolbar_sticky: true,
        autosave_ask_before_unload: true,
        autosave_interval: '30s',
        autosave_prefix: '{path}{query}-{id}-',
        autosave_restore_when_empty: false,
        autosave_retention: '2m',
        importcss_append: true,
        templates: template,
        /*template_cdate_format: '[Date Created (CDATE): %m/%d/%Y : %H:%M:%S]',
        template_mdate_format: '[Date Modified (MDATE): %m/%d/%Y : %H:%M:%S]',*/
        minHeight: 300,
        height: 400,
        maxHeight: 600,
        quickbars_selection_toolbar: 'bold italic underline | quicklink h3 | forecolor backcolor | alignleft aligncenter alignright',
        quickbars_insert_toolbar: false,
        powerpaste_word_import: 'clean',
        quickbars_image_toolbar: false,
        powerpaste_html_import: 'clean',
        noneditable_noneditable_class: 'mceNonEditable',
        toolbar_mode: 'sliding',
        contextmenu: false,
        // skin: useDarkMode ? 'oxide-dark' : 'oxide',
        // content_css: useDarkMode ? 'dark' : 'default',
        content_style: 'body { font-family:IRANSans,"tahoma"; font-size:14px }'
    });
}

function JDate() {
    var sundte = new Date();
    var yeardte = sundte.getFullYear();
    var monthdte = sundte.getMonth();
    var dtedte = sundte.getDate();
    var daydte = sundte.getDay();
    var sunyear;
    switch (daydte) {
        case 0:
            var today = "يکشنبه";
            break;
        case 1:
            var today = "دوشنبه";
            break;
        case 2:
            var today = "سه شنبه";
            break;
        case 3:
            var today = "چهارشنبه";
            break;
        case 4:
            var today = "پنجشنبه";
            break;
        case 5:
            var today = "جمعه";
            break;
        case 6:
            var today = "شنبه";
            break;
    }
    switch (monthdte) {
        case 0:
            sunyear = yeardte - 622;
            if (dtedte <= 20) {
                var sunmonth = "دي";
                var month = "11";
                var daysun = dtedte + 10;
            } else {
                var sunmonth = "بهمن";
                var month = "10";
                var daysun = dtedte - 20;
            }
            break;
        case 1:
            sunyear = yeardte - 622;
            if (dtedte <= 19) {
                var sunmonth = "بهمن";
                var month = "11";
                var daysun = dtedte + 11;
            } else {
                var sunmonth = "اسفند";
                var month = "12";
                var daysun = dtedte - 19;
            }
            break;
        case 2:
            {
                if ((yeardte - 621) % 4 == 0) var i = 10;
                else var i = 9;
                if (dtedte <= 20) {
                    sunyear = yeardte - 622;
                    var sunmonth = "اسفند";
                    var month = "12";
                    var daysun = dtedte + i;
                } else {
                    sunyear = yeardte - 621;
                    var sunmonth = "فروردين";
                    var month = "01";
                    var daysun = dtedte - 20;
                }
            }
            break;
        case 3:
            sunyear = yeardte - 621;
            if (dtedte <= 20) {
                var sunmonth = "فروردين";
                var month = "01";
                var daysun = dtedte + 11;
            } else {
                var sunmonth = "ارديبهشت";
                var month = "02";
                var daysun = dtedte - 20;
            }
            break;
        case 4:
            sunyear = yeardte - 621;
            if (dtedte <= 21) {
                var sunmonth = "ارديبهشت";
                var month = "02";
                var daysun = dtedte + 10;
            } else {
                var sunmonth = "خرداد";
                var month = "03";
                var daysun = dtedte - 21;
            }

            break;
        case 5:
            sunyear = yeardte - 621;
            if (dtedte <= 21) {
                var sunmonth = "خرداد";
                var month = "03";
                var daysun = dtedte + 10;
            } else {
                var sunmonth = "تير";
                var month = "04";
                var daysun = dtedte - 21;
            }
            break;
        case 6:
            sunyear = yeardte - 621;
            if (dtedte <= 22) {
                var sunmonth = "تير";
                var month = "04";
                var daysun = dtedte + 9;
            } else {
                var sunmonth = "مرداد";
                var month = "05";
                var daysun = dtedte - 22;
            }
            break;
        case 7:
            sunyear = yeardte - 621;
            if (dtedte <= 22) {
                var sunmonth = "مرداد";
                var month = "05";
                var daysun = dtedte + 9;
            } else {
                var sunmonth = "شهريور";
                var month = "06";
                var daysun = dtedte - 22;
            }
            break;
        case 8:
            sunyear = yeardte - 621;
            if (dtedte <= 22) {
                var sunmonth = "شهريور";
                var month = "06";
                var daysun = dtedte + 9;
            } else {
                var sunmonth = "مهر";
                var month = "07";
                var daysun = dtedte + 22;
            }
            break;
        case 9:
            sunyear = yeardte - 621;
            if (dtedte <= 22) {
                var sunmonth = "مهر";
                var month = "07";
                var daysun = dtedte + 8;
            } else {
                var sunmonth = "آبان";
                var month = "08";
                var daysun = dtedte - 22;
            }
            break;
        case 10:
            sunyear = yeardte - 621;
            if (dtedte <= 21) {
                var sunmonth = "آبان";
                var month = "08";
                var daysun = dtedte + 9;
            } else {
                var sunmonth = "آذر";
                var month = "09";
                var daysun = dtedte - 21;
            }

            break;
        case 11:
            sunyear = yeardte - 621;
            if (dtedte <= 19) {
                var sunmonth = "آذر";
                var month = "09";
                var daysun = dtedte + 9;
            } else {
                var sunmonth = "دي";
                var month = "10";
                var daysun = dtedte + 21;
            }
            break;
    }
    return [sunyear + "/" + month + "/" + [daysun], sunyear, sunmonth, today, [daysun]];
}

function En2Fa(str) {
    return str.replace(/\d/g, d => '۰۱۲۳۴۵۶۷۸۹'[d]);
}

function Fa2En(str) {
    return str.replace(/[۰-۹]/g, d => '۰۱۲۳۴۵۶۷۸۹'.indexOf(d));
}

function filePreview(input, id) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function (e) {
            $('#' + id).attr('src', e.target.result);
        };
        reader.readAsDataURL(input.files[0]);
    }
}