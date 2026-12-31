<?php

/**
 * @package     Joomla.Site
 * @subpackage  mod_backcall
 *
 * @copyright   (C) 2006 Open Source Matters, Inc. <https://www.joomla.org>
 * @license     GNU General Public License version 2 or later; see LICENSE.txt
 */

defined('_JEXEC') or die;

use Joomla\CMS\HTML\HTMLHelper;
use Joomla\CMS\Language\Text;
use Joomla\CMS\Uri\Uri;

$useEmailCode = (int) $params->get('email_code_confirm', 0) === 1;
$buttonText = trim(htmlspecialchars($params->get('button_text', ''), ENT_QUOTES, 'UTF-8'));

if ($buttonText == '') {
    $buttonText = Text::_('MOD_BACKCALL_BUTTONTEXT');
}
$headerText = trim($params->get('header_text', ''));

if ($headerText == '') {
    $headerText = $buttonText;
}
?>
<style>
.backcall_mainbutt {
    display: none !important;
}

#modal-default-actpopup<?php echo $module->id; ?> {
    max-width: 520px !important;
    overflow: hidden !important;
    border: 1px solid rgba(255, 255, 255, .1) !important;
    border-radius: 20px !important;
    box-shadow: 0 20px 60px rgba(0, 0, 0, .7) !important;
}

#modal-default-actpopup<?php echo $module->id; ?> .iziModal-header {
    padding: 26px 35px !important;
    border-radius: 20px 20px 0 0 !important;
    background: linear-gradient(135deg, #3d1520 0%, #5a1f2e 100%) !important;
}

#modal-default-actpopup<?php echo $module->id; ?> .iziModal-header-icon {
    display: none;
}

#modal-default-actpopup<?php echo $module->id; ?> .iziModal-header-title {
    margin: 0;
    color: #fff;
    font-family: Georgia, serif;
    font-size: 22px;
    font-weight: 400;
    letter-spacing: .5px;
    line-height: 1.3;
    text-transform: none;
}

#modal-default-actpopup<?php echo $module->id; ?> .iziModal-button-close {
    border-radius: 50%;
    background-color: rgba(255, 255, 255, .15);
}

#modal-default-actpopup<?php echo $module->id; ?> .iziModal-button-close:hover {
    background-color: rgba(255, 255, 255, .25);
}

#modal-default-actpopup<?php echo $module->id; ?> .iziModal-content {
    padding: 24px !important;
    border-radius: 0 0 20px 20px !important;
    background: #fff !important;
}

#modal-default-actpopup<?php echo $module->id; ?> .popup_act_content > form > input[type="text"],
#modal-default-actpopup<?php echo $module->id; ?> .popup_act_content > form > input[type="email"] {
    box-sizing: border-box;
    width: 100% !important;
    margin-bottom: 20px !important;
    padding: 16px 20px !important;
    border: 2px solid #e0e0e0 !important;
    border-radius: 10px !important;
    background: #fafafa !important;
    color: #333 !important;
    font-size: 16px !important;
}

#modal-default-actpopup<?php echo $module->id; ?> .popup_act_content > form > input[type="text"]:focus,
#modal-default-actpopup<?php echo $module->id; ?> .popup_act_content > form > input[type="email"]:focus {
    border-color: #b91d3b !important;
    outline: none !important;
    background: #fff !important;
    box-shadow: 0 0 0 4px rgba(185, 29, 59, .08) !important;
}

#modal-default-actpopup<?php echo $module->id; ?> .buttonform {
    width: 100% !important;
    margin-top: 20px !important;
    padding: 18px 30px !important;
    border: 0 !important;
    border-radius: 10px !important;
    background: #b91d3b !important;
    color: #fff !important;
    cursor: pointer !important;
    font-size: 16px !important;
    font-weight: 600 !important;
    letter-spacing: 1px !important;
    text-transform: uppercase !important;
}

#modal-default-actpopup<?php echo $module->id; ?> .buttonform:hover {
    background: #9b1831 !important;
    box-shadow: 0 4px 15px rgba(185, 29, 59, .3) !important;
}

#modal-default-actpopup<?php echo $module->id; ?> .pretext_backcall,
#modal-default-actpopup<?php echo $module->id; ?> .posttext_backcall {
    margin-bottom: 20px !important;
    padding: 16px 20px !important;
    border-left: 3px solid #b91d3b !important;
    border-radius: 8px !important;
    background: #f9f5f6 !important;
    color: #555 !important;
    font-size: 14px !important;
    line-height: 1.6 !important;
}

@media (max-width: 768px) {
    #modal-default-actpopup<?php echo $module->id; ?> {
        width: 95% !important;
        border-radius: 16px !important;
    }

    #modal-default-actpopup<?php echo $module->id; ?> .iziModal-header {
        padding: 25px 20px !important;
        border-radius: 16px 16px 0 0 !important;
    }

    #modal-default-actpopup<?php echo $module->id; ?> .iziModal-header-title {
        font-size: 18px;
    }

    #modal-default-actpopup<?php echo $module->id; ?> .iziModal-content {
        padding: 24px 20px !important;
        border-radius: 0 0 16px 16px !important;
    }

    #modal-default-actpopup<?php echo $module->id; ?> .buttonform {
        padding: 16px 25px !important;
        font-size: 15px !important;
    }
}
</style>
<script>
    document.addEventListener('DOMContentLoaded', function(){
        jQuery("#modal-default-actpopup<?php echo $module->id; ?>").iziModal({
            focusInput: false
        });
        jQuery("#modal-default-actpopup<?php echo $module->id; ?>").iziModal("setFullscreen", false);
    });
    function open_act_popup<?php echo $module->id; ?> () {
        jQuery("#modal-default-actpopup<?php echo $module->id; ?>").iziModal("open", {

        });
    }
</script>
<div class="backcall_mainbutt <?php echo $mainbuttonclass ?>">
    <a onclick="open_act_popup<?php echo $module->id; ?>()" id="CallBackButton" type="button"
       class="btn btn-success btn-backcallstart">
        <?php echo $buttonText; ?>
    </a>
</div>
<div id="modal-default-actpopup<?php echo $module->id; ?>" style="display: none;">
    <div class="iziModal-header iziModal-noSubtitle">
        <i class="iziModal-header-icon" aria-hidden="true"><svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.2 11.4 11.4 0 0 0 3.6.6 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1 11.4 11.4 0 0 0 .6 3.6 1 1 0 0 1-.3 1L6.6 10.8z"/></svg></i>
        <h2 class="iziModal-header-title"><?php echo htmlspecialchars($headerText, ENT_QUOTES, 'UTF-8'); ?></h2>
        <p class="iziModal-header-subtitle"></p>
        <div class="iziModal-header-buttons">
            <a href="javascript:void(0)" class="iziModal-button iziModal-button-close" data-izimodal-close=""></a>
        </div>
    </div>
    <div class="iziModal-wrap">
        <div class="iziModal-content">
            <div class="popup_act_content">
                <form method="post" action="<?php echo Uri::root() ?>index.php?option=com_backcall&task=call.send" id="<?php echo $formbackcall ?>" name="<?php echo $formbackcall ?>" autocomplete="off"<?php if ($useEmailCode) { ?> data-email-code="1"<?php } ?>>
                    <?php if ($params->get('phone_mask') && $params->get('phone_mask') != '') { ?>
                        <script>
                            jQuery(function ($) {
                                var $phone = jQuery("#<?php echo $phone_input ?>");
                                $phone.mask("<?php echo $params->get('phone_mask') ?>");
                                $phone.on("focus click", function() {
                                    var val = this.value;
                                    var pos = val.indexOf("_");
                                    if (pos === -1) pos = val.length;
                                    if (this.setSelectionRange) {
                                        this.setSelectionRange(pos, pos);
                                    }
                                });
                            });
                        </script>
                    <?php } ?>
                    <?php if ($params->get('pretext') && $params->get('pretext') != '') { ?>
                        <div class="pretext_backcall">
                            <?php echo $params->get('pretext') ?>
                        </div>
                    <?php } ?>
                    <input required="true" id="<?php echo $name_input ?>" type="text" name="name" autocomplete="off"
                           placeholder="<?php echo Text::_('MOD_BACKCALL_ENTERNAME'); ?>"/>
                    <input required="true" id="<?php echo $phone_input ?>" type="text" name="phone" autocomplete="off"
                           placeholder="<?php echo Text::_('MOD_BACKCALL_ENTERPHONE'); ?>"/>
                    <?php if ($useEmailCode) { ?>
                    <input required="true" id="email<?php echo (int) $module->id; ?>" type="email" name="email" autocomplete="off"
                           placeholder="<?php echo Text::_('COM_BACKCALL_ENTER_EMAIL'); ?>"/>
                    <div id="backcall-code-block-<?php echo (int) $module->id; ?>" class="backcall-code-block" hidden>
                        <p class="backcall-code-text"><?php echo Text::sprintf('MOD_BACKCALL_CODE_SENT', '<strong class="backcall-code-email"></strong>'); ?></p>
                        <div class="backcall-code-inputs">
                            <input type="tel" class="backcall-code-digit" inputmode="numeric" maxlength="1" pattern="[0-9]*" autocomplete="off">
                            <input type="tel" class="backcall-code-digit" inputmode="numeric" maxlength="1" pattern="[0-9]*" autocomplete="off">
                            <input type="tel" class="backcall-code-digit" inputmode="numeric" maxlength="1" pattern="[0-9]*" autocomplete="off">
                            <input type="tel" class="backcall-code-digit" inputmode="numeric" maxlength="1" pattern="[0-9]*" autocomplete="off">
                        </div>
                        <p class="backcall-code-error"></p>
                        <button type="button" class="backcall-code-cancel btn btn-danger"><?php echo Text::_('MOD_BACKCALL_CODE_CANCEL'); ?></button>
                    </div>
                    <?php echo HTMLHelper::_('form.token'); ?>
                    <?php } ?>
                    <input type="hidden" name="module_id" value="<?php echo $module->id; ?>">
                    <input type="hidden" name="backcall_action" value="sendsend">
                    <input type="hidden" name="option" value="com_backcall">
                    <input type="hidden" name="task" value="call.send">
                    <input type="hidden" name="returl" value="<?php echo $url ?>">
                    <?php require __DIR__ . '/default_consents.php'; ?>
                    <input class="buttonform btn btn-primary btn-lg"
                           id="<?php echo $buttonbackcall ?>" type="submit"
                           value="<?php echo Text::_('MOD_BACKCALL_BUTTONTEXT'); ?>"
                           <?php if (!empty($backcallConsentRequired)) { ?>disabled="disabled"<?php } ?>
                    />
                    <?php if ($params->get('posttext') && $params->get('posttext') != '') { ?>
                        <div class="posttext_backcall">
                            <?php echo $params->get('posttext') ?>
                        </div>
                    <?php } ?>
                </form>
            </div>
        </div>
    </div>
</div>
<script src="<?php echo URI::root() . 'media/com_backcall/js/jquery.maskedinput.min.js' ?>"></script>
<script src="<?php echo \Joomla\CMS\Uri\Uri::root() ?>media/com_backcall/js/iziModal.js"></script>
