$(document).ready(function() {
    $(".form-search input").focus();

    $(".contacts-carousel li img").click(function() {
        var src = $(this).attr("src");
        var img = $(this).closest(".contacts-carousel").prev(".carousel").find("img")
        $(img).fadeOut(function() {
            img.attr("src", src);
        }).fadeIn();
    });

    $('#carousel').elastislide();





    if ($(".countries").length > 0) {
        function formatFlags(state) {
            if (!state.id)
                return state.text;
            return "<img style='padding-right:10px;' src='assets/image/plugins/select2/countries/" + state.id.toLowerCase() + ".gif'/>" + state.text;
        }
        $(".countries").select2({
            formatResult: formatFlags,
            formatSelection: formatFlags,
            escapeMarkup: function(m) {
                return m;
            }
        });
    }
    if ($(".cities").length > 0) {
        function formatIcons(option) {
            return "<img style='padding-right:10px;' src='assets/image/icons/mini-balloon.png'/>" + option.text;
        }
        $(".cities").select2({
            formatResult: formatIcons,
            formatSelection: formatIcons,
            escapeMarkup: function(m) {
                return m;
            }
        });
    }
});
(function($, window) {
    // http://jsfiddle.net/AndreasPizsa/NzvKC/
    var theTimer = 0;
    var theElement = null;
    var theLastPosition = {x: 0, y: 0};
    $('[data-toggle]')
            .closest('li')
            .on('mouseenter', function(inEvent) {
                if (theElement)
                    theElement.removeClass('open');
                window.clearTimeout(theTimer);
                theElement = $(this);

                theTimer = window.setTimeout(function() {
                    theElement.addClass('open');
                });
            })
            .on('mousemove', function(inEvent) {
                if (Math.abs(theLastPosition.x - inEvent.ScreenX) > 4 ||
                        Math.abs(theLastPosition.y - inEvent.ScreenY) > 4)
                {
                    theLastPosition.x = inEvent.ScreenX;
                    theLastPosition.y = inEvent.ScreenY;
                    return;
                }

                if (theElement.hasClass('open'))
                    return;
                window.clearTimeout(theTimer);
                theTimer = window.setTimeout(function() {
                    theElement.addClass('open');
                });
            })
            .on('mouseleave', function(inEvent) {
                window.clearTimeout(theTimer);
                theElement = $(this);
                theTimer = window.setTimeout(function() {
                    theElement.removeClass('open');
                });
            });
})(jQuery, window);