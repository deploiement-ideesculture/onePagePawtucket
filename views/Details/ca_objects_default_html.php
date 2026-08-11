<?php
/* views/Details/ca_objects_default_html.php — Monopage theme
 * Fiche objet chargée dans caMediaPanel (popup).
 * Le bouton .mp-close est capturé par closeButtonSelector dans pageFooter.php.
 */
$t_object        = $this->getVar('item');
$va_access_values = caGetUserAccessValues($this->request);

$title = htmlspecialchars($t_object->get('ca_objects.preferred_labels.name') ?: _t('Sans titre'));
$idno  = $t_object->get('ca_objects.idno');
$type  = $t_object->get('ca_objects.type_id', array('convertCodesToDisplayText' => true));
$desc  = $t_object->get('ca_objects.description');
?>
<div class="mp-detail" id="mpDetailContent">
	<button class="mp-close" aria-label="<?= _t('Fermer'); ?>">
        Retour à la liste
    </button>

	<div class="mp-detail-body">
		<div class="mp-detail-media">
            <?php
                if ($t_object->get('ca_object_representations.media.large.url', array('checkAccess' => $va_access_values))) {
            ?>
			    <img src="<?= $t_object->get('ca_object_representations.media.large.url', array('checkAccess' => $va_access_values)); ?>"
                 alt="<?= $title; ?>" class="mp-detail-image">
            <?php
                } else {
                    ?>
                        <div class="mp-no-photo">
                            <i class="fa fa-image fa-2x" aria-label="media placeholder"></i>
                        </div>
                    <?php
                }
            ?>
		</div>
		<div class="mp-detail-info">
			<h1 class="mp-detail-title"><?= $title; ?></h1>

			<?php if ($idno): ?>
			<div class="mp-detail-field">
				<label><?= _t('N° inventaire'); ?></label>
				<span><?= htmlspecialchars($idno); ?></span>
			</div>
			<?php endif; ?>

			<?php if ($type): ?>
			<div class="mp-detail-field">
				<label><?= _t('Type'); ?></label>
				<span><?= htmlspecialchars($type); ?></span>
			</div>
			<?php endif; ?>

			<?php if ($desc): ?>
			<div class="mp-detail-field">
				<label><?= _t('Description'); ?></label>
				<p><?= nl2br(htmlspecialchars($desc)); ?></p>
			</div>
			<?php endif; ?>

			<?php
			// Affichage dynamique de tous les attributs CA (simples + conteneurs)
			$already_shown = array('description');
			$db = new Db();
			$qr_el = $db->query(
				"SELECT me.element_id, me.element_code, mel.name AS label, me.datatype
				 FROM ca_metadata_elements me
				 JOIN ca_metadata_element_labels mel ON me.element_id = mel.element_id
				 JOIN ca_metadata_type_restrictions mtr ON me.element_id = mtr.element_id
				 WHERE mtr.table_num = 57
				 GROUP BY me.element_id
				 ORDER BY me.rank, me.element_code"
			);

			while ($qr_el->nextRow()):
				$code     = $qr_el->get('element_code');
				$label    = $qr_el->get('label');
				$datatype = (int)$qr_el->get('datatype');
				$el_id    = (int)$qr_el->get('element_id');

				if (in_array($code, $already_shown)) continue;

				if ($datatype === 0):
					// Conteneur : afficher chaque sous-élément non vide sur une ligne
					$qr_sub = $db->query(
						"SELECT me2.element_code AS sub_code, mel2.name AS sub_label
						 FROM ca_metadata_elements me2
						 JOIN ca_metadata_element_labels mel2 ON me2.element_id = mel2.element_id
						 WHERE me2.parent_id = ? AND me2.datatype > 0
						 GROUP BY me2.element_id ORDER BY me2.rank",
						$el_id
					);
					$sub_elements = array();
					while ($qr_sub->nextRow()) {
						$sub_elements[] = array('code' => $qr_sub->get('sub_code'), 'label' => $qr_sub->get('sub_label'));
					}
					if (empty($sub_elements)) continue;

					$parts = array();
					foreach ($sub_elements as $sub) {
						$val = $t_object->get('ca_objects.' . $code . '.' . $sub['code'],
							array('convertCodesToDisplayText' => true, 'checkAccess' => $va_access_values));
						if (!strlen(trim((string)$val))) continue;
						$parts[] = $sub['label'] !== $label ? ('<span class="mp-sub-label">' . htmlspecialchars(_t($sub['label'])) . ' : </span> ') . htmlspecialchars($val) : htmlspecialchars($val);
					}
					if (empty($parts)) continue;
					?>
					<div class="mp-detail-field">
						<label><?= htmlspecialchars($label); ?></label>
						<p><?= implode('<br>', $parts); ?></p>
					</div>
					<?php
				else:
					// Attribut simple
					$value = $t_object->get('ca_objects.' . $code,
						array('convertCodesToDisplayText' => true, 'checkAccess' => $va_access_values));
					if (!strlen(trim((string)$value))) continue;
					?>
					<div class="mp-detail-field">
						<label><?= htmlspecialchars($label); ?></label>
						<p><?= nl2br(htmlspecialchars($value)); ?></p>
					</div>
					<?php
				endif;
			endwhile;
            ?>
			<hr class="mp-relations-divider">
			{{{
				<ifcount code="ca_objects_x_objects" min="1">
					<h2 class="mp-relations-title"><?= _t('Objets liés'); ?></h2>
				</ifcount>
                <unit relativeTo="ca_objects_x_objects">
                    <unit relativeTo="ca_objects">
                        <span class="mp-related">^ca_objects.preferred_labels</span>
                    </unit>
					<span class="mp-rel-type">^relationship_typename</span>
                </unit>
            }}}
			{{{
				<ifcount code="ca_objects_x_places" min="1">
					<h2 class="mp-relations-title"><?= _t('Lieux liés'); ?></h2>
				</ifcount>
                <unit relativeTo="ca_objects_x_places">
                    <unit relativeTo="ca_places">
                        <span class="mp-related">^ca_places.preferred_labels</span>
                    </unit>
					<span class="mp-rel-type">^relationship_typename</span>
                </unit>
            }}}
			{{{
				<ifcount code="ca_objects_x_collections" min="1">
					<h2 class="mp-relations-title"><?= _t('Collections liées'); ?></h2>
				</ifcount>
                <unit relativeTo="ca_objects_x_collections">
                    <unit relativeTo="ca_collections">
                        <span class="mp-related">^ca_collections.preferred_labels</span>
                    </unit>
					<span class="mp-rel-type">^relationship_typename</span>
                </unit>
            }}}
            {{{
				<ifcount code="ca_objects_x_entities" min="1">
					<h2 class="mp-relations-title"><?= _t('Personnes liées'); ?></h2>
				</ifcount>
                <unit relativeTo="ca_objects_x_entities">
                    <unit relativeTo="ca_entities">
                        <span class="mp-related">^ca_entities.preferred_labels.displayname</span>
                    </unit>
					<span class="mp-rel-type">^relationship_typename</span>
                </unit>
            }}}
		</div>
	</div>
</div>
