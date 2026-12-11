<?php
require_once __DIR__ . '/../ui_translations.php';

function omoTensionSourceLang(): array
{
    return [
        'space_hint' => ['text' => 'Choisissez un espace dans lequel vous avez le droit de créer des tensions.', 'context' => 'Tension space assignment picker help.'],
        'no_target' => ['text' => 'Vous ne disposez d’aucun espace autorisé pour créer une tension.', 'context' => 'Empty state when no tension creation destination is allowed.'],
        'existing' => ['text' => 'Mes tensions', 'context' => 'Tab listing only the current user s active tensions in the current organization, including in admin mode.'],
        'shared' => ['text' => 'Tensions partagées', 'context' => 'Tab listing the active tensions shared with the viewer.'],
        'organization_header' => ['text' => 'Organisation {name}', 'context' => 'Current organization in the tension drawer.'],
        'tabs' => ['text' => 'Gestion des tensions', 'context' => 'Accessible label for tension popup tabs.'],
        'empty' => ['text' => "Vous n'avez pas encore de tension dans cette organisation.", 'context' => 'Empty personal tension list in the current organization.'],
        'empty_shared' => ['text' => 'Aucune tension partagée avec vous dans cette organisation.', 'context' => 'Empty shared tension list.'],
        'loading' => ['text' => 'Chargement des tensions...', 'context' => 'Tension list progress.'],
        'load_failed' => ['text' => 'Impossible de charger les tensions.', 'context' => 'Tension list loading error.'],
        'refresh' => ['text' => 'Actualiser', 'context' => 'Reload the organization tension list.'],
        'actions' => ['text' => 'Actions pour {title}', 'context' => 'Accessible label for a tension row action menu.'],
        'edit' => ['text' => 'Modifier', 'context' => 'Edit a tension from its action menu.'],
        'edit_title' => ['text' => 'Modifier la tension', 'context' => 'Tab used when editing a saved tension.'],
        'edit_forbidden' => ['text' => 'Vous ne pouvez pas modifier cette tension.', 'context' => 'Editing someone else’s tension is forbidden.'],
        'stale' => ['text' => 'Cette tension a été modifiée entre-temps. Rouvrez sa fiche pour reprendre la dernière version.', 'context' => 'A concurrent tension edit prevented this save.'],
        'catalog_stale' => ['text' => 'Les types de tensions ont changé. Rouvrez le tiroir pour afficher les nouveaux champs.', 'context' => 'The tension editor was opened with an outdated organization catalog.'],
        'type' => ['text' => 'Type de tension', 'context' => 'Selects the type of this tension.'],
        'visibility' => ['text' => 'Visibilité', 'context' => 'Selects who can see the tension and its follow-up.'],
        'visibility_role' => ['text' => 'Partagée avec les membres du rôle sélectionné.', 'context' => 'Help for role visibility.'],
        'visibility_circle' => ['text' => 'Partagée avec le cercle sélectionné ou celui du rôle sélectionné.', 'context' => 'Help for circle visibility.'],
        'follow_up' => ['text' => 'Suivi de la tension', 'context' => 'Expandable section for the optional follow-up fields.'],
        'follow_up_help' => ['text' => 'Indiquez la prochaine étape et complétez la fiche après l’action.', 'context' => 'Help for optional tension follow-up fields.'],
        'follow_up_lean' => ['text' => 'Précisez le résultat attendu et le rôle qui testera l’action. Ajoutez ensuite l’effet observé.', 'context' => 'Help for follow-up on a lean problem or improvement.'],
        'follow_up_interpersonal' => ['text' => 'Précisez le besoin exprimé, la demande à aborder et la suite convenue.', 'context' => 'Help for interpersonal tension follow-up.'],
        'follow_up_structure' => ['text' => 'Précisez le changement de rôle, de règle ou de structure à examiner.', 'context' => 'Help for governance tension follow-up.'],
        'handled' => ['text' => 'Traité', 'context' => 'Status of a completed tension.'],
        'open' => ['text' => 'À traiter', 'context' => 'Status of a tension still being processed.'],
        'handled_help' => ['text' => 'Pour passer à « Traité », renseignez tous les champs de suivi. Saisissez n/a si un champ est sans objet.', 'context' => 'What is needed before marking a tension as handled.'],
        'date_placeholder' => ['text' => 'AAAA-MM-JJ ou n/a', 'context' => 'Example format accepted in a tension date field.'],
        'open_calendar' => ['text' => 'Ouvrir le calendrier', 'context' => 'Label for the native date picker in a tension field.'],
        'previous_field' => ['text' => 'Champ de suivi précédent', 'context' => 'Fallback label for a historic tension answer.'],
        'delete' => ['text' => 'Supprimer', 'context' => 'Remove an active tension.'],
        'deleting' => ['text' => 'Suppression...', 'context' => 'Delete button progress.'],
        'confirm_delete' => ['text' => 'Supprimer la tension "{title}" ?', 'context' => 'Confirmation before removing a tension.'],
        'deleted' => ['text' => 'Tension supprimée.', 'context' => 'Successful tension removal.'],
        'delete_failed' => ['text' => 'Impossible de supprimer cette tension.', 'context' => 'Tension removal error.'],
        'forbidden' => ['text' => 'Vous ne pouvez pas supprimer cette tension.', 'context' => 'Tension removal permission denied.'],
        'not_found' => ['text' => 'Tension introuvable.', 'context' => 'Missing tension in the requested organization.'],
    ];
}

function omoTensionT(string $key, array $params = []): string
{
    static $sourceLang = null;
    static $lang = null;
    if ($sourceLang === null) {
        $sourceLang = omoTensionSourceLang();
        $locale = translationBundleResolveRequestLocale('lang', translationBundleGetSupportedLocales(), 'fr');
        $lang = loadTranslationBundle('tension_popup', $locale, $sourceLang);
    }
    return t($key, $params, $lang, $sourceLang);
}
