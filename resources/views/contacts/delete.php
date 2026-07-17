<?php

use App\Models\Contact;

if(!isset($_GET['id']) or !is_numeric($_GET['id'])) {
	header('Location: index.php?status=error');
	exit();
}

$contact = Contact::getContact($_GET['id']);

if(!$contact instanceof Contact) {
	header('Location: index.php?status=error');
	exit;
}

if(isset($_POST['excluir'])) {

	$contact->destroy();

	header('Location: index.php?status=success');
	exit();
}


include __DIR__ . '/../../../resources/views/include/deleteConfirmation.php';

	