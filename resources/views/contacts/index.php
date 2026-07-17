<?php

	$mensagem = '';
	if(isset($_GET['status'])) {
		switch($_GET['status']) {
			case 'success':
				$mensagem = '<div class="alert alert-success">Ação executada com sucesso!</div>';
				break;
			case 'error':
				$mensagem = '<div class="alert alert-danger">Ação não executada!</div>';
				break;
		}
	}

	$results = '';
	foreach ($contacts as $contact) {
		$results .= '<tr>';
		$results .= '<th scope="row">' . $contact->id . '</th>';
		$results .= '<td>' . $contact->name . '</td>';
		$results .= '<td>' . $contact->phone . '</td>';
		$results .= '<td>' . $contact->state?->name . '</td>';
		$results .= '<td>' . $contact->city?->name . '</td>';
		$results .= '<td>';
		$results .= '<a href="index.php?action=edit&id=' . $contact->id . '" class="btn btn-primary btn-sm">Editar</a> ';
		$results .= '<a href="index.php?action=delete&id=' . $contact->id . '" class="btn btn-danger btn-sm">Excluir</a>';
		$results .= '</td>';
		$results .= '</tr>';
	}

	$results = !empty($results) ? $results : '<tr><td colspan="6" class="text-center">Nenhum contato encontrado</td></tr>';

?>

<main>

	<?= $mensagem ?>

	<section>
		<a href="index.php?action=create">
			<button class="btn btn-success mb-3">Novo Contato</button>
		</a>
	</section>

	<section>
		<form method="get">
			<div class="row my-4">
				
				<div class="col-md-11">
					<label>Buscar contato</label>
					<input type="text" class="form-control" name="search" placeholder="Buscar contato..." value="<?=$search?>">
				</div>

				<div class="col-md-1 d-flex align-items-end">
					<button type="submit" class="btn btn-primary">Filtrar</button>
				</div>

			</div>
		</form>
	</section>

	<section>
		<table class="table bg-light mt-3">
			<thead>
				<tr>
					<th scope="col">#</th>
					<th scope="col">Nome</th>
					<th scope="col">Telefone</th>
					<th scope="col">Estado</th>
					<th scope="col">Cidade</th>
					<th scope="col">Ações</th>
				</tr>
			</thead>
			<tbody>
				<?= $results ?>
			</tbody>
		</table>
	</section>

</main>