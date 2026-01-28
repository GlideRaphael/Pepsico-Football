<?php

session_start();

include 'mvc.php';
include 'biblioteca.php';
$is_page = true;
$tituloPagina = "";

switch ($page) {
	case 'home':
		$tituloPagina = "Home";
		break;
	case 'info':
		$tituloPagina = "Pontuação";
		break;
	case 'game':
		$tituloPagina = "Game";
		break;
}

if ($is_page) {
	include 'core/header.php';
	include 'view/' . $page . '.php';
	include 'core/footer.php';
}
