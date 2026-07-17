<?php

define('TITLE', 'Cadastrar Contato');

use App\Models\City;
use App\Models\Contact;
use App\Models\State;

$contact = new Contact();
$states = State::getStates();
$cities = City::getCities();

if(isset($_POST['name'], $_POST['phone'])) {

	$contact->name = $_POST['name'];
	$contact->phone = $_POST['phone'];
	$contact->state_id = $_POST['state_id'] ?? null;
	$contact->city_id = $_POST['city_id'] ?? null;
	$contact->save();

	header('Location: index.php?status=success');
	exit();
}


include __DIR__ . '/../../../resources/views/include/contactForm.php';

	