jQuery.fn.extend({
    dsu_upload: function(file, id) {
        $(".upload").before('<div class="sub"></div>');
        target = $("div.container .sub").last();
        $(target).append("<img>");
        $(target).find('img').attr("src", file);
        $(target).find('img').attr("image_id", id);
        $(target).append("<a href='#' class='close'>x</a>");

        if ($("div.container .sub").length == 1) {
            $(target).addClass('principal');
        }


        $(target).find('.close').click(function(e) {
            e.preventDefault();
            var div_sub = $(this).closest('.sub');
            $.ajax({
                url: base_url + 'galeria/remover',
                type: 'post',
                data: {image: div_sub.find('img').attr("src"), id: div_sub.find('img').attr("image_id")},
                dataType: 'html'
            }).done(function(msg) {
                if (div_sub.hasClass('principal')) {
                    $("div.container .sub").last().addClass(".principal");
                }
                div_sub.remove();
                $(".upload").show();
            }).fail(function(jqXHR, textStatus) {
                alert("Falha ao excluir a imagem");
            });
        });

        return true;
    }
});