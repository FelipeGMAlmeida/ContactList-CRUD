<?php

define('TITLE', 'Editar Contato');

use App\Models\City;
use App\Models\Contact;
use App\Models\State;

if(!isset($_GET['id']) or !is_numeric($_GET['id'])) {
	header('Location: index.php?status=error');
	exit();
}

$contact = Contact::getContact($_GET['id']);
$states = State::getStates();
$cities = City::getCities();

if(!$contact instanceof Contact) {
	header('Location: index.php?status=error');
	exit;
}

if(isset($_POST['name'], $_POST['phone'])) {

	$contact->name = $_POST['name'];
	$contact->phone = $_POST['phone'];
	$contact->state_id = $_POST['state_id'] === '' ? null : $_POST['state_id'];
	$contact->city_id = $_POST['city_id'] === '' ? null : $_POST['city_id'];
	$contact->update();

	header('Location: index.php?status=success');
	exit();
}

include __DIR__ . '/../../../resources/views/include/contactForm.php';
	