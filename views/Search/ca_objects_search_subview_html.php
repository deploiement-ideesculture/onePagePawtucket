<?php
/* views/Search/ca_objects_search_subview_html.php — Monopage theme
 * Affiche les objets comme liste de cartes cliquables (photo + titre + n° inventaire).
 * Le clic ouvre la fiche dans caMediaPanel via l'event delegation du footer.
 */
$qr_results      = $this->getVar('result');
$va_access_values = caGetUserAccessValues($this->request);

$vs_search 			= (string)$this->request->getParameter('search', pString);
$vs_sort_by 			= (string)$this->request->getParameter('sortBy', pString);
$vn_start		 	= (int)$this->request->getParameter('start', pInteger);
$vn_count = 0;

$o_icons_conf = caGetIconsConfig();
$vs_placeholder = $o_icons_conf->get('placeholder_media_icon') ?: '<i class="fa fa-image fa-2x"></i>';
$qr_results->seek($vn_start);

if ($qr_results && $qr_results->numHits() > 0):
	while ($qr_results->nextHit()):
		if($vn_count < $vn_start) { $vn_count++; continue; }
		$object_id = (int)$qr_results->get('ca_objects.object_id');
		$title     = $qr_results->get('ca_objects.preferred_labels.name') ?: _t('Sans titre');
		$idno      = $qr_results->get('ca_objects.idno');

		$image = $qr_results->get('ca_object_representations.media.medium', array('checkAccess' => $va_access_values));
		if (!$image) { $image = '<div class="mp-no-photo">' . $vs_placeholder . '</div>'; }

		$card = '<div class="mp-object-card">'
			. '<div class="mp-object-thumb">' . $image . '</div>'
			. '<div class="mp-object-info">'
			. '<h3 class="mp-object-title">' . htmlspecialchars($title) . '</h3>'
			. ($idno ? '<p class="mp-object-idno">' . htmlspecialchars($idno) . '</p>' : '')
			. '</div></div>';
		echo caDetailLink($this->request, $card, 'mp-object-link', 'ca_objects', $object_id);
		$vn_count++;
		if($vn_count >= $vn_start + 36) break;
	endwhile;
elseif(!$vn_start):
?>
<p class="mp-no-results"><?= _t('Aucun résultat pour cette recherche'); ?></p>
<?php
endif;
