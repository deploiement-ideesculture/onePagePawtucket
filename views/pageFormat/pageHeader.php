<?php
$app_display_name = $this->request->config->get("app_display_name");
$search_url = caNavUrl($this->request, '', 'MultiSearch', 'Index');
$home_url   = caNavUrl($this->request, '', 'Front', 'Index');
$is_front   = ($this->request->getController() === 'Front');
$vs_search  = htmlspecialchars($this->request->getParameter('search', pString) ?? '');
?><!DOCTYPE html>
<html lang="fr">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, minimum-scale=1.0"/>
	<?= MetaTagManager::getHTML(); ?>
	<?= AssetLoadManager::getLoadHTML($this->request); ?>
	<title><?= (MetaTagManager::getWindowTitle()) ? MetaTagManager::getWindowTitle() : htmlspecialchars($app_display_name); ?></title>
	<link rel="stylesheet" href="<?= __CA_URL_ROOT__; ?>/themes/monopage/assets/monopage/monopage.css">
</head>
<body>
<header id="mp-header">
	<a href="<?= $home_url; ?>" class="mp-site-name"><?= htmlspecialchars($app_display_name); ?></a>
	<?php if (!$is_front): ?>
	<form class="mp-header-search" action="<?= $search_url; ?>" role="search">
		<input type="text" name="search" value="<?= $vs_search; ?>" placeholder="Rechercher..." autocomplete="off" aria-label="Recherche">
		<button type="submit" aria-label="Lancer la recherche">&#128269;</button>
	</form>
	<?php endif; ?>
</header>
<div id="main"><div id="pageArea" <?= caGetPageCSSClasses(); ?>>
