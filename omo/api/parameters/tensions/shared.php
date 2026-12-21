<?php

function omoTensionSettingsT(string $key): string
{
    static $lang = null;
    $sourceLang = [
        'description' => ['text' => 'Choisissez les types proposés dans cette organisation et les champs à renseigner pour marquer chaque fiche comme traitée.', 'context' => 'Explanation above the organization tension catalog editor.'],
        'type_label' => ['text' => 'Nom du type', 'context' => 'Tension type name field.'],
        'type_active' => ['text' => 'Proposer ce type pour les nouvelles fiches', 'context' => 'Enable a type for new tension records.'],
        'field_label' => ['text' => 'Nom du champ', 'context' => 'Configurable tension field name.'],
        'field_format' => ['text' => 'Format du champ', 'context' => 'Configurable tension field format.'],
        'field_active' => ['text' => 'Inclure ce champ dans le suivi', 'context' => 'Include a field in the form and handled validation.'],
        'text' => ['text' => 'Texte', 'context' => 'Free-form tension follow-up field format.'],
        'date' => ['text' => 'Date', 'context' => 'Date tension follow-up field format.'],
        'add_type' => ['text' => 'Ajouter un type', 'context' => 'Add a type to the tension catalog.'],
        'new_type' => ['text' => 'Nouveau type', 'context' => 'Heading of a new tension type before it has a name.'],
        'add_field' => ['text' => 'Ajouter un champ', 'context' => 'Add a follow-up field to a tension type.'],
        'remove_new_type' => ['text' => 'Annuler l’ajout du type', 'context' => 'Remove a type that has not yet been saved.'],
        'remove_new_field' => ['text' => 'Annuler l’ajout du champ', 'context' => 'Remove a field that has not yet been saved.'],
        'save' => ['text' => 'Enregistrer', 'context' => 'Save the organization tension catalog.'],
        'saving' => ['text' => 'Enregistrement…', 'context' => 'Saving the organization tension catalog.'],
        'saved' => ['text' => 'Les types de tensions ont été enregistrés.', 'context' => 'Successful save of the tension catalog.'],
        'error' => ['text' => 'Impossible d’enregistrer les types de tensions.', 'context' => 'Failure to save the tension catalog.'],
        'invalid' => ['text' => 'Les types ou les champs transmis sont invalides. Rechargez les paramètres et réessayez.', 'context' => 'Invalid tension catalog data.'],
        'invalid_label' => ['text' => 'Renseignez le nom des types et des champs personnalisés.', 'context' => 'Missing or invalid catalog labels.'],
        'type_required' => ['text' => 'Gardez au moins un type disponible pour les nouvelles fiches.', 'context' => 'The catalog needs an active type for new tension records.'],
        'forbidden' => ['text' => 'Activez le mode administrateur de cette organisation pour modifier les types de tensions.', 'context' => 'Catalog changes need organization admin mode.'],
        'organization' => ['text' => 'Organisation introuvable.', 'context' => 'The catalog organization could not be loaded.'],
        'stale' => ['text' => 'Ces paramètres ont été modifiés entre-temps. Rouvrez-les avant de reprendre vos modifications.', 'context' => 'Another administrator already saved a newer catalog.'],
        'csrf' => ['text' => 'Rechargez cet écran, puis réessayez.', 'context' => 'Expired organization settings form.'],
    ];
    $lang ??= omoLoadTranslationBundle('omo_parameters_tensions', $sourceLang);
    return t($key, [], $lang, $sourceLang);
}

function omoTensionSettingsCanManage(int $organizationId): bool
{
    return $organizationId > 0 && commonGetCurrentUserId() > 0 && !commonGetCurrentShareLink()
        && commonCurrentUserHasOrganizationAccess($organizationId)
        && (commonCurrentUserIsSiteAdminModeEnabled()
            || (commonCurrentUserCanUseAdminMode($organizationId) && commonCurrentUserIsAdminModeEnabled($organizationId)));
}
