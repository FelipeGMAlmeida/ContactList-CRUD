<main>

	<section>
		<a href="index.php">
			<button class="btn btn-success mb-3">Voltar</button>
		</a>
	</section>

	<h2 class="mt-3"><?= TITLE ?></h2>

	<form method="post">

		<div class="form-group">
			<label for="name">Nome</label>
			<input type="text" class="form-control" name="name" id="name" value="<?= $contact->name ?>" required>
		</div>

		<div class="form-group">
			<label for="phone">Telefone</label>
			<input type="text" class="form-control" name="phone" id="phone" value="<?= $contact->phone ?>" required>
		</div>

		<div class="form-group">
			<label for="state_id">Estado</label>
			<select class="form-control" name="state_id" id="state_id">
				<option value="">Selecione um estado</option>
				<?php foreach ($states as $state): ?>
					<option value="<?= $state->id ?>" <?= (int)$contact->state_id == (int)$state->id ? 'selected' : '' ?>><?= $state->name ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="form-group">
			<label for="city_id">Cidade</label>
			<select class="form-control" name="city_id" id="city_id">
				<option value="">Selecione uma cidade</option>
				<?php foreach ($cities as $city): ?>
					<option value="<?= $city->id ?>" <?= (int)$contact->city_id == (int)$city->id ? 'selected' : '' ?>><?= $city->name ?></option>
				<?php endforeach; ?>
			</select>
		</div>

		<div class="form-group mt-3">
			<button type="submit" class="btn btn-success">Salvar</button>
		</div>
	</form>

</main>

<!-- Se você já não tiver o jQuery importado no seu header/footer, adicione esta linha antes do script: -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function() {
    // Quando o usuário alterar o select de Estado
    $('#state_id').change(function() {
        var stateId = $(this).val();
        var $citySelect = $('#city_id');

        // Se o usuário selecionou a opção vazia ("Selecione um estado")
        if (!stateId) {
            $citySelect.html('<option value="">Selecione uma cidade</option>');
            return;
        }

        // Mostra uma mensagem de "Carregando..." enquanto busca
        $citySelect.html('<option value="">Carregando cidades...</option>');

        // Faz a requisição AJAX para o nosso arquivo PHP
        $.getJSON('get_cities.php', { state_id: stateId }, function(data) {
            // Limpa o select e coloca a opção padrão
            $citySelect.html('<option value="">Selecione uma cidade</option>');

            // Preenche o select com as cidades que o PHP devolveu
            $.each(data, function(key, city) {
                $citySelect.append('<option value="' + city.id + '">' + city.name + '</option>');
            });
        }).fail(function() {
            $citySelect.html('<option value="">Erro ao carregar cidades</option>');
        });
    });
});
</script>