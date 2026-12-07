// Local app icons (custom.js). No-op if helper missing or APP_ICONS_PATH unset/missing.
var applicationsAppIcon = function(colNumber, row){
    if (typeof mr.appIcon !== 'function' || !mr.appIconsEnabled()) {
        return;
    }
    var col = $('td:eq('+colNumber+')', row),
        appName = col.text();
    col.empty().append(mr.appIcon(appName, appName));
}

// Preserve PHP listing: typing an applications column name sets that column to > 0
var applicationsColumnSearchFilter = function(colNumber, d){
    if (!d.search.value) {
        return;
    }
    $.each(d.columns, function(index, item){
        if (item.name == 'applications.' + d.search.value) {
            d.columns[index].search.value = '> 0';
        }
    });
}

var formatApplicationsObtainedFrom = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        obtained_from = col.text();
    obtained_from = obtained_from == 'unknown' ? i18n.t('unknown') :
    obtained_from = obtained_from == 'mac_app_store' ? i18n.t('applications.mac_app_store') :
    obtained_from = obtained_from == 'apple' ? "Apple" :
    obtained_from = obtained_from == 'safari' ? "Web Clip" :
    (obtained_from === 'identified_developer' ? i18n.t('applications.identified_developer') : obtained_from);
    col.text(obtained_from);
}

// Match PHP: absolute llll display, fromNow as title
var formatApplicationsLastModified = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        event = parseInt(col.html(), 10);
    if (event > 0) {
        var date = new Date(event * 1000);
        col.html('<span title="' + moment(date).fromNow() + '">'+ moment(date).format('llll')+'</span>');
    }
}

// Attached to runtime_environment column; also formats has64bit first (same order as PHP createdRow)
var formatApplicationsRuntimeEnvironment = function(colNumber, row){
    var colbit = $('td:eq('+(colNumber-1)+')', row).text();
    var colvar = $('td:eq('+colNumber+')', row).text();
    colvar = colvar == 'arch_x86' && colbit == '1' ? 'Intel 64-bit' :
    colvar = colvar == 'arch_x86' && colbit == '0' ? 'Intel 32-bit' :
    colvar = colvar == 'arch_i64' ? 'Intel 64-bit' :
    colvar = colvar == 'arch_i32_i64' ? 'Intel 32/64-bit' :
    colvar = colvar == 'arch_i32' ? 'Intel 32-bit' :
    colvar = colvar == 'arch_arm_i64' ? 'Universal 2' :
    colvar = colvar == 'arch_ios' ? 'Apple Silicon' :
    colvar = colvar == 'arch_other' ? 'Unknown' :
    colvar = colvar == 'arch_arm' ? 'Apple Silicon' :
    colvar = colvar == 'arch_web' ? 'Web App' :
    (colvar == 'arch_arm' ? 'Apple Silicon' : colvar);
    $('td:eq('+colNumber+')', row).text(colvar);

    // has64bit is the previous column and has no YAML formatter of its own
    colvar = colbit == '1' ? i18n.t('yes') :
    (colbit == '0' ? i18n.t('no') : '');
    $('td:eq('+(colNumber-1)+')', row).text(colvar);
}
