--
-- Update sql for MailWizz EMA from version 2.7.4 to 2.7.5
--
INSERT INTO `survey_field_type` (`type_id`, `name`, `identifier`, `class_alias`, `description`, `date_added`, `last_updated`) VALUES
(NULL, 'Heading', 'heading', 'customer.components.survey-field-builder.heading.SurveyFieldBuilderTypeHeading', 'Heading', NOW(), NOW());