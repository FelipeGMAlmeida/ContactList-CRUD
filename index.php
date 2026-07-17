<?php

require_once __DIR__ . '/vendor/autoload.php';
define('RAIZ_PROJETO', __DIR__);

use App\Models\Contact;

// Captura a ação da URL. Se não tiver nada, o padrão é 'index'
$action = $_GET['action'] ?? 'index';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'create') {
        // Nós incluímos o create.php apenas para ele ler as variáveis $_POST e salvar
        include __DIR__ . '/resources/views/contacts/create.php';
        exit(); // O create.php já vai dar o redirect e parar a execução aqui!
    }
	if ($action === 'edit') {
		// Nós incluímos o edit.php apenas para ele ler as variáveis $_POST e salvar
		include __DIR__ . '/resources/views/contacts/edit.php';
		exit(); // O edit.php já vai dar o redirect e parar a execução aqui!
	}
	if ($action === 'delete') {
        // Nós incluímos o create.php apenas para ele ler as variáveis $_POST e salvar
        include __DIR__ . '/resources/views/contacts/delete.php';
        exit(); // O create.php já vai dar o redirect e parar a execução aqui!
    }
    // No futuro, se tiver ação de salvar a edição (POST no edit), você trata aqui também!
}

include __DIR__ . '/resources/views/include/header.php';

// Estrutura de decisão (Roteador simples)
switch ($action) {
    case 'create':
        include __DIR__ . '/resources/views/contacts/create.php';
        break;
        
    case 'edit':
        include __DIR__ . '/resources/views/contacts/edit.php';
        break;
        
    case 'delete':
        include __DIR__ . '/resources/views/contacts/delete.php';
        break;
        
    case 'index':
    default:

		$search = filter_input(INPUT_GET, 'search', FILTER_UNSAFE_RAW);
        $search = trim($search ?? '');

        // Buscamos todos os contatos passando o termo de busca para a Model
        $contacts = Contact::getContacts($search);

        //$contacts = Contact::getContacts();
        include __DIR__ . '/resources/views/contacts/index.php';
        break;
}
include __DIR__ . '/resources/views/include/footer.php';
