<?php
/* views/Search/multisearch_results_html.php — Monopage theme
 * Affiche uniquement les objets (bloc "objects") pour le multisearch.
 */
$va_results = $this->getVar('results');
$vs_search  = $this->getVar('searchForDisplay');
$vn_total   = isset($va_results['objects']) ? (int)$va_results['objects']['count'] : 0;
$vs_search_display = htmlspecialchars(trim($vs_search, '*'));

if($this->request->getParameter('start', pInteger)) {
	echo $va_results['objects']['html'];
	die();
}

?>
<h2 class="mp-search-heading">
<?php if ($vn_total > 0): ?>
	<?= empty($vs_search_display) ? _t('%1 objet(s) trouvé(s)', $vn_total) : _t('%1 objet(s) pour « %2 »', $vn_total, $vs_search_display); ?>
<?php else: ?>
	<?= empty($vs_search_display) ? _t('Aucun résultat') : _t('Aucun résultat pour « %1 »', $vs_search_display); ?>
<?php endif; ?>
</h2>
<?php
if (!empty($va_results['objects']['html'])) {
	echo '<div class="mp-object-grid">' . $va_results['objects']['html'] . '</div>';
}
