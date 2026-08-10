$(function() {
    var $localeTabs = $('ul.orangegate_translationsLocales, ul.a2lix_translationsLocales');
    var deferredEditors = {};

    $localeTabs.on('click', 'a', function(evt) {
        evt.preventDefault();
        $(this).tab('show');
    });

    function paneOf($el) {
        return $el.closest('.tab-pane, .orangegate_translationsFields > div, .a2lix_translationsFields > div');
    }

    function isHiddenPane($el) {
        var $pane = paneOf($el);
        return $pane.length > 0 && !$pane.hasClass('active');
    }

    function restoreEditorsIn($pane) {
        if (typeof CKEDITOR === 'undefined' || !$pane.length) {
            return;
        }

        $pane.find('textarea').each(function() {
            var id = this.id;
            if (!id) {
                return;
            }

            if (deferredEditors[id]) {
                CKEDITOR.replace(id, deferredEditors[id]);
                delete deferredEditors[id];
                return;
            }

            var instance = CKEDITOR.instances[id];
            if (!instance) {
                return;
            }

            try {
                instance.resize('100%', instance.config.height || 200, true, false);
            } catch (e) {
                var config = instance.config;
                instance.destroy(true);
                CKEDITOR.replace(id, config);
            }
        });
    }

    // CKEditor 4 often fails when replace() runs inside display:none tab panes.
    // Tear down those instances and recreate when the locale tab is shown.
    setTimeout(function() {
        if (typeof CKEDITOR === 'undefined') {
            return;
        }

        Object.keys(CKEDITOR.instances).forEach(function(id) {
            var $ta = $('#' + id);
            if (!$ta.length || !isHiddenPane($ta)) {
                return;
            }

            deferredEditors[id] = CKEDITOR.instances[id].config;
            CKEDITOR.instances[id].destroy(true);
        });

        restoreEditorsIn($('.a2lix_translationsFields > .tab-pane.active, .orangegate_translationsFields > .tab-pane.active').first());
    }, 0);

    $localeTabs.on('shown.bs.tab', 'a', function(evt) {
        var target = $(evt.target).attr('data-target') || $(evt.target).attr('href');
        restoreEditorsIn($(target));
    });

    $('div.orangegate_translationsLocalesSelector').on('change', 'input', function() {
        var $tabs = $('ul.orangegate_translationsLocales');

        $('div.orangegate_translationsLocalesSelector').find('input').each(function() {
            $tabs.find('li:has(a[data-target=".orangegate_translationsFields-' + this.value + '"])').toggle(this.checked);
        });

        $('ul.orangegate_translationsLocales li:visible:first').find('a').tab('show');
    }).trigger('change');
});
