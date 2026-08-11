<?php /* views/pageFormat/pageFooter.php — Monopage theme */ ?>
</div><!-- end pageArea --></div><!-- end main -->
<footer id="mp-footer">
	<small>&copy; <?= htmlspecialchars($this->request->config->get('app_display_name')); ?> - déployé par Idéesculture</small>
</footer>
<?= TooltipManager::getLoadHTML(); ?>
<div id="caMediaPanel" role="dialog" aria-modal="true" aria-label="<?= htmlspecialchars(_t("Détail de l'objet")); ?>">
	<div id="caMediaPanelContentArea"></div>
</div>
<script type="text/javascript">
var caMediaPanel;
jQuery(document).ready(function() {
	/* Initialisation du panel flottant pour les fiches objets */
	if (caUI.initPanel) {
		caMediaPanel = caUI.initPanel({
			panelID: 'caMediaPanel',
			panelContentID: 'caMediaPanelContentArea',
			onCloseCallback: function(data) {
				if (data && data.url) { window.location = data.url; }
			},
			exposeBackgroundColor: '#000000',
			exposeBackgroundOpacity: 0.60,
			panelTransitionSpeed: 280,
			allowMobileSafariZooming: true,
			mobileSafariViewportTagID: '_msafari_viewport',
			closeButtonSelector: '.mp-close'
		});
	}

	/* Ouvrir les fiches dans le panel au lieu de naviguer (inclut les résultats chargés en AJAX) */
	jQuery(document).on('click', 'a.mp-object-link', function(e) {
		e.preventDefault();
		if (caMediaPanel) {
			caMediaPanel.showPanel(jQuery(this).attr('href'));
		}
		return false;
	});
});
</script>
<?= $this->render("Cookies/banner_html.php"); ?>
</body>
</html>
