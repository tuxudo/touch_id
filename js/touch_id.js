var formatTouchIDEnabledDisabled = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();
    colvar = colvar == '1' ? '<span class="label label-success">'+i18n.t('enabled')+'</span>' :
    (colvar === '0' ? '<span class="label label-danger">'+i18n.t('disabled')+'</span>' : colvar)
    col.html(colvar)
}

var formatTouchIDTimeout = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();

    if (colvar >= 0 && colvar !== "") {
        col.html('<span title="'+colvar+' seconds">'+touchid_secondsToHms(colvar)+'</span>');
    }
}

var formatTouchIDFingerprints = function(colNumber, row){
    var col = $('td:eq('+colNumber+')', row),
        colvar = col.text();
    
    // Use .text() for safe content, avoid HTML injection
    col.text(colvar.replace(/\n/g, " | ").replace(/\\/g, ""));
}

// Touch ID Fingerprints filter for widget search components
var touch_id_fingerprints_filter = function(colNumber, d) {
    
    // Look for 'No fingerprints' keyword
    if (d.search.value == 'No fingerprints') {
        // Add column specific search - exact match
        d.columns[colNumber].search.value = 'No fingerprints';
        // Clear global search
        d.search.value = '';
    }
    
    // Look for 'fingerprints_yes' keyword - devices with fingerprints (containing digits)
    if (d.search.value == 'fingerprints_yes') {
        // Use LIKE pattern to match any string containing a digit
        // Match pattern with opening parenthesis (user IDs) or dash (before count)
        // This will match entries like "gil (502) - 1 fingerprint" or "chloe (502) - 3 fingerprints"
        // Using %(% pattern to match entries with user IDs in parentheses, which all fingerprint entries have
        d.columns[colNumber].search.value = '%(%';
        // Clear global search
        d.search.value = '';
    }
}

var touch_id_enabled_filter = function(colNumber, d) {
    if (d.search.value == 'touch_id_enabled_yes') {
        d.columns[colNumber].search.value = '= 1';
        d.search.value = '';
    } else if (d.search.value == 'touch_id_enabled_no') {
        d.columns[colNumber].search.value = '= 0';
        d.search.value = '';
    }
}

var touch_id_unlock_filter = function(colNumber, d) {
    if (d.search.value == 'touch_id_unlock_yes') {
        d.columns[colNumber].search.value = '= 1';
        d.search.value = '';
    } else if (d.search.value == 'touch_id_unlock_no') {
        d.columns[colNumber].search.value = '= 0';
        d.search.value = '';
    }
}

function touchid_secondsToHms(d) {
    d = Number(d);
    var h = Math.floor(d / 3600);
    var m = Math.floor(d % 3600 / 60);
    var s = Math.floor(d % 3600 % 60);

    var parts = [];
    if (h > 0) {
        parts.push(h + 'h');
    }
    if (m > 0) {
        parts.push(m + 'm');
    }
    if (s > 0 || parts.length === 0) {
        parts.push(s + 's');
    }
    
    return parts.join(' ');
}