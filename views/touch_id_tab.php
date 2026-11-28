<div id="touch_id-tab"></div>

<div id="lister" style="font-size: large; float: right;">
    <a href="/show/listing/touch_id/touch_id" title="List">
        <i class="btn btn-default tab-btn fa fa-list-alt"></i>
    </a>
</div>
<div id="report_btn" style="font-size: large; float: right;">
    <a href="/show/report/touch_id/touch_id_report" title="Report">
        <i class="btn btn-default tab-btn fa fa-bar-chart-o"></i>
    </a>
</div>
<h2><i class="fa fa-fingerprint"></i> <span data-i18n="touch_id.touch_id"></span></h2>
<div id="touch_id-msg" data-i18n="listing.loading" class="col-lg-12 text-center"></div>


<script>
$(document).on('appReady', function(){
    var $touchIdCnt = $('#touch_id-cnt');

    function esc(s) {
        return $('<div>').text(s == null ? '' : String(s)).html();
    }

    $.getJSON(appUrl + '/module/touch_id/get_tab_data/' + serialNumber, function(d){
        if( ! d ||  d['enabled'] == null){
            // Change loading message to no data; claim badge so prefetch cannot stick.
            $('#touch_id-msg').text(i18n.t('no_data'));
            $touchIdCnt.empty().hide()
                .removeClass('alert-success alert-warning alert-danger alert-info')
                .removeAttr('data-mr-badge-pending')
                .attr('data-mr-badge-from-tab', '1');

        } else {

            // Hide loading/no data message
            $('#touch_id-msg').text('');

            var fingerprintRaw = (d.fingerprints || '').toString().replace(/\\/g, '').trim();
            var hasFingerprints = fingerprintRaw !== '' && fingerprintRaw !== 'No fingerprints';
            var touchIdEnabled = Number(d.enabled) === 1;
            var badgeYes = touchIdEnabled && hasFingerprints;

            $touchIdCnt
                .text(i18n.t(badgeYes ? 'yes' : 'no'))
                .removeClass('alert-success alert-warning alert-danger alert-info')
                .addClass(badgeYes ? 'alert-success' : 'alert-warning')
                .attr('data-mr-badge-from-tab', '1')
                .css('display', '');

            // Generate rows from data
            var rows = ''
            for (var prop in d){
                // Do nothing for empty values to blank them
                if ((d[prop] == '' || d[prop] == null) && d[prop] != "0"){
                    rows = rows

                // Format booleans
                } else if((prop == 'enabled' || prop == 'unlock') && d[prop] == 1){
                    rows = rows + '<tr><th>'+esc(i18n.t('touch_id.'+prop))+'</th><td><span class="label label-success">'+esc(i18n.t('enabled'))+'</span></td></tr>';
                } else if((prop == 'enabled' || prop == 'unlock') && d[prop] == 0){
                    rows = rows + '<tr><th>'+esc(i18n.t('touch_id.'+prop))+'</th><td><span class="label label-danger">'+esc(i18n.t('disabled'))+'</span></td></tr>';

                // Format timeouts
                } else if((prop == 'timeout' || prop == 'match_timeout' || prop == 'passcode_input_timeout') && d[prop] >= 0){
                    var formattedTime = touchid_secondsToHms(d[prop]);
                    rows = rows + '<tr><th>'+esc(i18n.t('touch_id.'+prop))+'</th><td>'+esc(formattedTime)+'</td></tr>';

                // Format fingerprints — username + Bootstrap count badge
                } else if(prop == "fingerprints"){
                    var fingerprintText = (d[prop] || '').toString().replace(/\\/g, "");
                    var displayContent = '';

                    if (fingerprintText && fingerprintText !== "No fingerprints") {
                        var lines = fingerprintText.split('\n');
                        for (var i = 0; i < lines.length; i++) {
                            var line = lines[i].trim();
                            if (!line || line.indexOf('fingerprint') === -1) {
                                continue;
                            }
                            // e.g. "username (123) - 2 fingerprints"
                            var countMatch = line.match(/- (\d+) fingerprint/);
                            var userMatch = line.match(/^([^(]+)/);
                            var uidMatch = line.match(/\((\d+)\)/);
                            if (!countMatch || !userMatch) {
                                continue;
                            }
                            var count = parseInt(countMatch[1], 10);
                            var username = userMatch[1].trim();
                            var uid = uidMatch ? uidMatch[1] : '';
                            var countLabel = count === 1
                                ? i18n.t('touch_id.fingerprint_one')
                                : i18n.t('touch_id.fingerprint_other', {count: count});
                            displayContent +=
                                '<div style="margin-bottom:4px;">' +
                                    $('<div>').text(username).html() +
                                    (uid ? ' <span class="text-muted">(' + $('<div>').text(uid).html() + ')</span>' : '') +
                                    ' <span class="badge" title="' + $('<div>').text(countLabel).html() + '">' +
                                        count +
                                    '</span>' +
                                '</div>';
                        }
                    }

                    if (!displayContent) {
                        displayContent = '<span class="text-muted">' +
                            $('<div>').text(i18n.t('touch_id.no_fingerprints')).html() +
                            '</span>';
                    }

                    rows = rows + '<tr><th>'+esc(i18n.t('touch_id.'+prop))+'</th><td>'+displayContent+'</td></tr>';

                // Else, build out rows 
                } else {
                    rows = rows + '<tr><th>'+esc(i18n.t('touch_id.'+prop))+'</th><td>'+esc(d[prop])+'</td></tr>';
                }
            }

            $('#touch_id-tab')
                .append($('<div style="max-width:550px;">')
                    .append($('<table>')
                        .addClass('table table-striped table-condensed')
                        .append($('<tbody>')
                            .append(rows))))
        }
    }).fail(function() {
        $('#touch_id-msg').text(i18n.t('error.loading'));
        // Fail ≠ no fingerprints: show ? so transient errors don't wipe a good prefetch.
        $touchIdCnt
            .text('?')
            .removeClass('alert-success alert-warning alert-danger alert-info')
            .addClass('alert-warning')
            .removeAttr('data-mr-badge-pending data-mr-badge-from-tab')
            
            .css('display', '');
    });
});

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
</script>
