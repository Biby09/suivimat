<?php
/*
    Liste, création, modification et suppression des catégories d'une organisation, avec leurs champs personnalisés.
    Un clic sur le nom d'une catégorie ouvre le modal de modification ; « × » la supprime (après confirmation).
    Prérequis : $organisation (Organisation) doit être défini avant l'inclusion.
    Optionnel : $category_setup_in_modal = true si les boutons « Annuler » et « Enregistrer » sont dans le pied du modal
    (includes/modals/category-setup-modal.php) au lieu d'être sous le formulaire.
    Après chaque création, modification ou suppression, l'événement « categories-changed » est émis sur document
    (detail.categories : liste à jour), par exemple pour recharger un formulaire d'objet.
*/
?>
<div id="category-setup" data-organisation-id="<?= $organisation->getId() ?>">
    <ul class="list-group mb-3" data-role="list" aria-live="polite"></ul>
    <p class="text-muted" data-role="empty" hidden>Aucune catégorie pour le moment.</p>
    <div data-role="list-message" aria-live="polite"></div>

    <div class="card">
        <div class="card-body">
            <h3 class="fs-6 mb-3">Nouvelle catégorie</h3>
            <form id="category-setup-form" data-role="form" novalidate>
                <div class="mb-3">
                    <label for="category-setup-name" class="form-label">Nom de la catégorie</label>
                    <input type="text" class="form-control" id="category-setup-name" name="name" maxlength="50" required placeholder="Ex. Tentes">
                    <div class="invalid-feedback">Le nom est requis.</div>
                </div>

                <div class="mb-3">
                    <label for="category-setup-parent" class="form-label">Catégorie parente <span class="text-muted">(optionnel)</span></label>
                    <select class="form-select" id="category-setup-parent" name="parent_id">
                        <option value="">Aucune</option>
                    </select>
                </div>

                <fieldset class="mb-3">
                    <legend class="form-label fs-6 mb-1">Champs personnalisés <span class="text-muted">(optionnel)</span></legend>
                    <p class="form-text mt-0">Informations à renseigner pour chaque objet de cette catégorie. Ex. « Nombre de places », « Taille ».
                        La valeur par défaut s'affiche pour chaque objet de la catégorie dont le champ n'est pas rempli.</p>
                    <div class="d-flex flex-column gap-2 mb-2" data-role="fields"></div>
                    <button type="button" class="btn btn-sm btn-outline-primary" data-role="add-field">+ Ajouter un champ</button>
                </fieldset>

                <div data-role="message" aria-live="polite"></div>

                <?php if (empty($category_setup_in_modal)): ?>
                    <div class="d-flex gap-2 justify-content-end">
                        <button type="button" class="btn btn-outline-secondary" data-role="cancel" hidden>Annuler</button>
                        <button type="submit" class="btn btn-primary" data-role="submit">Enregistrer</button>
                    </div>
                <?php else: ?>
                    <!-- « Enregistrer » (pied du modal) ferme le modal ; ce bouton le garde ouvert pour enchaîner -->
                    <div class="text-end">
                        <button type="button" class="btn btn-sm btn-primary" data-role="submit-next" hidden>+ Ajouter une catégorie</button>
                    </div>
                <?php endif; ?>
            </form>
        </div>
    </div>

    <?php include $_SERVER['DOCUMENT_ROOT'] . '/includes/modals/edit-category-modal.php'; ?>
</div>
<!-- category-fields.js avant category-setup.js : les scripts « defer » s'exécutent dans l'ordre de la page -->
<script src="<?= asset('/scripts/category-fields.js') ?>" defer></script>
<script src="<?= asset('/scripts/category-setup.js') ?>" defer></script>
