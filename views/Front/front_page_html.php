<?php
/* views/Front/front_page_html.php — Monopage theme
 * Affiche la barre de recherche + tous les objets par défaut.
 * La recherche filtre la liste via AJAX.
 */
$search_url       = caNavUrl($this->request, '', 'MultiSearch', 'Index');
$app_display_name = $this->request->config->get('app_display_name');
$va_access_values = caGetUserAccessValues($this->request);
$vn_count = 0;

$o_search  = new ObjectSearch();
$qr_all    = $o_search->search('*', array(
	'checkAccess' => $va_access_values,
	'sort'        => 'ca_object_representations.representation_id',
	'sortDirection' => 'desc',
//	'limit' => 100,
));

$o_icons_conf   = caGetIconsConfig();
$vs_placeholder = $o_icons_conf->get('placeholder_media_icon') ?: '<i class="fa fa-image fa-2x"></i>';
?>
<div class="mp-top">
	<h1 class="mp-hero-title"><?= htmlspecialchars($app_display_name); ?></h1>
	<form class="mp-hero-search" id="mp-search-form" action="<?= $search_url; ?>" role="search">
		<input type="text" name="search" id="mp-search-input"
		       placeholder="Rechercher dans la collection…"
		       autocomplete="off" aria-label="Recherche dans la collection">
		<button type="submit">
            <i class="fa fa-search" aria-hidden="true"></i>
            <span class="sr-only">Lancer la recherche</span>
        </button>
	</form>
</div>

<div id="mp-results">
	<p class="mp-search-heading"><?= _t('%1 objet(s) trouvé(s)', $qr_all->numHits()); ?></p>
    <div class="mp-object-grid">
<?php
while ($qr_all->nextHit()):
	$object_id = (int)$qr_all->get('ca_objects.object_id');
	$title     = $qr_all->get('ca_objects.preferred_labels.name') ?: _t('Sans titre');
	$idno      = $qr_all->get('ca_objects.idno');
	$image     = $qr_all->get('ca_object_representations.media.medium', array('checkAccess' => $va_access_values));
	if (!$image) { $image = '<div class="mp-no-photo">' . $vs_placeholder . '</div>'; }

	$card = '<div class="mp-object-card">'
		. '<div class="mp-object-thumb">' . $image . '</div>'
		. '<div class="mp-object-info">'
		. '<h3 class="mp-object-title">' . htmlspecialchars($title) . '</h3>'
		. ($idno ? '<p class="mp-object-idno">' . htmlspecialchars($idno) . '</p>' : '')
		. '</div></div>';
	echo caDetailLink($this->request, $card, 'mp-object-link', 'ca_objects', $object_id);
	$vn_count++;
	if($vn_count >= 36) break;
endwhile;
?>
    </div>
</div>

<script type="text/javascript">
jQuery(document).ready(function() {
	var $results = jQuery('#mp-results');
    var $searchTimer;
	var $start = 36;
    jQuery('#mp-search-input').on('input', function() {
        clearTimeout($searchTimer);
        $searchTimer = setTimeout(function() {
            jQuery('#mp-search-form').submit();
        }, 400);
    });
	jQuery('#mp-search-form').on('submit', function(e) {
		e.preventDefault();
		var $form  = jQuery(this);
		var search = jQuery('#mp-search-input').val().trim();

		$results.addClass('mp-loading');

		jQuery.get($form.attr('action'), {search: search + '*'}, function(html) {
			var $doc    = jQuery('<div>').html(html);
			var $area   = $doc.find('#pageArea');
			var content = $area.length ? $area.html() : html;
			$results.removeClass('mp-loading').html(content);
		}).fail(function() { $form[0].submit(); });
	});
	jQuery(document).on('scroll', function() {
		if($results.hasClass('mp-loading')) return;

		var $grid = jQuery('.mp-object-grid');
		var $scroll = jQuery(this).scrollTop();

		if ($scroll >= $results.height() - $results.offset().top - 900) {
			$results.addClass('mp-loading');
			jQuery.get(jQuery('#mp-search-form').attr('action'), {search: jQuery('#mp-search-input').val().trim() + '*', start: $start}, function(html) {
				$results.removeClass('mp-loading');
				$grid.append(html);
				$start += 36;
			}).fail(function() { jQuery('#mp-search-form')[0].submit(); });
		}

		if(!jQuery('#resultsToTop').length && $scroll >= 400) {
			jQuery('body').append('<a id="resultsToTop" aria-label="Retour en haut"><i class="fa fa-arrow-up"></i></a>');
			jQuery('#resultsToTop').on('click', function(e) {
				e.preventDefault();
				jQuery('html, body').animate({scrollTop: 0}, 400, () => {
					setTimeout(() => {
						jQuery(this).remove();
					}, 100);
				});
			});
		} else if($scroll < 400) {
			jQuery('#resultsToTop').remove();
		}
	});
});
</script>
