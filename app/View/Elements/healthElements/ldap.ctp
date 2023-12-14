<div style="margin-left: 10px; border:1px solid #dddddd; margin-top:1px; width:100%; padding:10px">
    <h3><?php echo __('LDAP overview, testing and diagnostics'); ?></h3>
    <p><?php echo __('MISP currently supports two integrations for LDAP authentication, authorization and user control.'); ?></p>
    <ul>
        <li>ApacheSecureAuth
            <ul>
                <li><?php echo __('3rd party contribution.'); ?></li>
                <li><?php echo __('Untested (including security) by the MISP-project team.'); ?></li>
                <li><?php echo __('Limited functionality (can only put users into one organization or role).'); ?></li>
                <li><?php echo __('It is also quite difficult to configure. Some parts are done by the webserver, some by MISP.'); ?></li>
            </ul>
        </li>
        <li>LDAP (new)
            <ul>
                <li><?php echo __('The alternative based on ldaprecord.com does not yet exists.'); ?></li>
        </li>
    </ul>

    </ul>


    </p><br>
    <!-- <div class="accordion-group">
        <div class="accordion-heading">
            <a class="accordion-toggle" data-toggle="collapse" data-parent="accordion" href="#collapse_ApacheSecureAuth"><b>ApacheSecureAuth</b></a>
        </div>
        <div id="collapse_ApacheSecureAuth" class="accordion-body collapse">
            <div class="accordion-inner">
-->
    <h3><?php echo __('ApacheSecureAuth'); ?></h3>
    <p><?php echo __('Something something ApacheSecureAuth'); ?></p>
    <div class="diagnostics-box">
        <?php
        $message = $asaDiag['test'] ? $asaDiag['test'] : "Unknown";
        $colour = $asaDiag['testColour'] ? $asaDiag['testColour'] : "inherit";
        echo __('ApacheSecureAuth test result') . ' … <span style="color:' . $colour . ';">' . $message . '</span>';
        ?>
    </div>
    <div>
        <span class="btn btn-inverse" role="button" tabindex="0" aria-label="<?php echo __('ApacheSecureAuth connection test'); ?>" title="<?php echo __('ApacheSecureAuth connection test'); ?>" style="padding-top:1px;padding-bottom:1px;" onClick="ldapDiag('asa','conntest')"><?php echo __('Connection test'); ?></span>
        <span class="btn btn-inverse" role="button" tabindex="0" aria-label="<?php echo __('ApacheSecureAuth service user authentication test'); ?>" title="<?php echo __('ApacheSecureAuth service user authentication test'); ?>" style="padding-top:1px;padding-bottom:1px;" onClick="ldapDiag('asa','serviceauth')"><?php echo __('Service user authentication test'); ?></span>
    </div>
    <!-- </div>
        </div>
    </div>-->
    <br>
    <!--<div class="accordion-group">
        <div class="accordion-heading">
            <a class="accordion-toggle" data-toggle="collapse" data-parent="accordion" href="#collapse_LDAP_R"><b>LDAP (new)</b></a>
        </div>
        <div id="collapse_LDAP_R" class="accordion-body collapse">
            <div class="accordion-inner">
                secret contents
            </div>
        </div>
    </div> -->
    <h3><?php echo __('LDAP (new)'); ?></h3>
    <p><?php echo __('Something something LDAP'); ?></p>
    <div class="diagnostics-box">
        <?php
        $message = $ldapDiag['test'] ? $ldapDiag['test'] : "Unknown";
        $colour = $ldapDiag['testColour'] ? $ldapDiag['testColour'] : "inherit";
        echo __('LDAP test result') . ' … <span style="color:' . $colour . ';">' . $message . '</span>';
        ?>
    </div>
    <div>
        <span class="btn btn-inverse" role="button" tabindex="0" aria-label="<?php echo __('LDAP connection test'); ?>" title="<?php echo __('LDAP connection test'); ?>" style="padding-top:1px;padding-bottom:1px;" onClick="ldapDiag('ldap','conntest')"><?php echo __('Connection test'); ?></span>
        <span class="btn btn-inverse" role="button" tabindex="0" aria-label="<?php echo __('LDAP service user authentication test'); ?>" title="<?php echo __('LDAP service user authentication test'); ?>" style="padding-top:1px;padding-bottom:1px;" onClick="ldapDiag('ldap','serviceauth')"><?php echo __('Service user authentication test'); ?></span>
    </div>
</div>