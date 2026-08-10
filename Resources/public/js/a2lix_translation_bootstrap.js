$(function() {
    var $localeTabs = $('ul.orangegate_translationsLocales, ul.a2lix_translationsLocales');
    var deferredEditors = {};

    $localeTabs.on('click', 'a', function(evt) {
        evt.preventDefault();
        $(this).tab('show');
    });

    function paneOf($el) {
        return $el.closest('.tab-pane');
    }

    function isHiddenPane($el) {
        var $pane = paneOf($el);
        return $pane.length > 0 && !$pane.hasClass('active');
    }

    function snapshotConfig(instance) {
        // Copy only serializable init options — live instance.config is unsafe after destroy().
        var cfg = instance.config || {};
        return {
            toolbar: cfg.toolbar,
            language: cfg.language,
            customConfig: cfg.customConfig === undefined ? '' : cfg.customConfig,
            versionCheck: cfg.versionCheck === undefined ? false : cfg.versionCheck,
            height: cfg.height,
            width: cfg.width,
            extraAllowedContent: cfg.extraAllowedContent,
            format_tags: cfg.format_tags,
            removeButtons: cfg.removeButtons,
            removePlugins: cfg.removePlugins
        };
    }

    function restoreEditorsIn($pane) {
        if (typeof CKEDITOR === 'undefined' || !$pane.length) {
            return;
        }

        $pane.find('textarea').each(function() {
            var id = this.id;
            if (!id || !deferredEditors[id]) {
                return;
            }

            CKEDITOR.replace(id, deferredEditors[id]);
            delete deferredEditors[id];
        });
    }

    // CKEditor 4 often fails when replace() runs inside display:none tab panes.
    // Defer those instances and recreate them when the locale tab is shown.
    setTimeout(function() {
        if (typeof CKEDITOR === 'undefined') {
            return;
        }

        Object.keys(CKEDITOR.instances).forEach(function(id) {
            var $ta = $('#' + id);
            if (!$ta.length || !isHiddenPane($ta)) {
                return;
            }

            deferredEditors[id] = snapshotConfig(CKEDITOR.instances[id]);
            CKEDITOR.instances[id].destroy(true);
        });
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
