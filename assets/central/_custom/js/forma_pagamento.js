$('.margin-top-10').ready(function() {
		Portfolio.init();
});

var Portfolio = function () {
    return {
        init: function () {
            $('.mix-grid').mixitup();
        }
    };
}();