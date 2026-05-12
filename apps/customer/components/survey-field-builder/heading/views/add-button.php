<?php declare(strict_types=1);
if (!defined('MW_PATH')) {
    exit('No direct script access allowed');
}

/**
 * This file is part of the MailWizz EMA application.
 *
 * @package MailWizz EMA
 * @author MailWizz Development Team <support@mailwizz.com>
 * @link https://www.mailwizz.com/
 * @copyright MailWizz EMA (https://www.mailwizz.com)
 * @license https://www.mailwizz.com/license/
 * @since 2.7.5
 */

?>


<a href="javascript:;" class="btn btn-primary btn-flat btn-add-heading-field">
    <?php echo IconHelper::make('create') . '&nbsp;' . t('survey_fields', 'Add heading'); ?>
</a>