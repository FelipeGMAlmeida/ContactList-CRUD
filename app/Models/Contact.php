<?php

namespace App\Models;

use App\Db\Database;
use PDO;

class Contact
{
	/**
	 * Identificador único do contato
	 * @var integer
	 */
	public $id;
	/**
	 * Nome do contato
	 * @var string
	 */
	public $name;
	/**
	 * Telefone do contato
	 * @var string
	 */
	public $phone;
	/**
	 * Email do contato
	 * @var string
	 */
	public $email;
	/**
	 * Identificador do estado
	 * @var integer
	 */
	public $state_id;
	/**
	 * Identificador da cidade
	 * @var integer
	 */
	public $city_id;

	private $state; // Propriedade para armazenar o estado relacionado
	private $city;  // Propriedade para armazenar a cidade relacionada

	/**
     * Relacionamento com o Estado
     * Busca o estado correspondente ao state_id do contato
     */
    public function getState()
    {
        if (empty($this->state_id)) return null;
        
        $db = new Database('states');
        // Buscamos apenas o estado correspondente ao ID deste contato
        return $db->select('id = ' . (int)$this->state_id)
                  ->fetchObject(State::class); // Retorna direto como objeto State ou false
    }

    /**
     * Relacionamento com a Cidade
     * Busca a cidade correspondente ao city_id do contato
     */
    public function getCity()
    {
        if (empty($this->city_id)) return null;
        
        $db = new Database('cities');
        return $db->select('id = ' . (int)$this->city_id)
                  ->fetchObject(City::class); // Retorna direto como objeto City ou false
    }

    /**
     * MÉTODO MÁGICO: Permite acessar os relacionamentos como propriedades.
     * Ex: $contact->state em vez de $contact->getState()
     */
    public function __get($key)
    {
        // Se tentarmos acessar $contact->state
        if ($key === 'state') {
            // Buscamos o estado e salvamos em cache no próprio objeto para evitar queries repetidas
            return $this->state = $this->getState();
        }

        // Se tentarmos acessar $contact->city
        if ($key === 'city') {
            return $this->city = $this->getCity();
        }
    }

	/**
	 * Método responsável por cadastrar um novo contato no banco
	 * @return boolean
	 */
	public function save()
	{
		// Insere o contato no banco
		$db = new Database('contacts');
		$this->id = $db->insert([
			'name' => $this->name,
			'phone' => $this->phone,
			'state_id' => $this->state_id,
			'city_id' => $this->city_id,
		]);

		return true;
	}

	/**
	 * Método responsável por atualizar um contato no banco
	 * @return boolean
	 */
	public function update()
	{
		return (new Database('contacts'))->update('id = ' . $this->id, [
			'name' => $this->name,
			'phone' => $this->phone,
			'state_id' => $this->state_id,
			'city_id' => $this->city_id,
		]);
	}

	/**
	 * Método responsável por excluir um contato do banco
	 * @return boolean
	 */
	public function destroy()
	{
		return (new Database('contacts'))->delete('id = ' . $this->id);
	}

	/**
	 * Método responsável por obter os contatos do banco de dados
	 * @param string $where
	 * @param string $order
	 * @param string $limit
	 * @return array
	 */ 
	public static function getContacts($search = '')
    {
        $db = new Database('contacts');
        
        // Se não houver busca, trazemos todos os contatos normalmente
        if (empty($search)) {
            return $db->select()->fetchAll(PDO::FETCH_CLASS, self::class);
        }

        // Se houver busca, fazemos uma query customizada com JOINs usando a conexão PDO direta do seu Database
        // Nota: Substitua 'states' e 'cities' pelos nomes exatos das suas tabelas se forem diferentes
        $query = "SELECT c.* FROM contacts c
                  LEFT JOIN states s ON s.id = c.state_id
                  LEFT JOIN cities ci ON ci.id = c.city_id
                  WHERE c.name LIKE :search 
                     OR c.phone LIKE :search 
                     OR s.name LIKE :search 
                     OR ci.name LIKE :search";

        // Obtendo a conexão PDO ativa do seu componente Database
        $connection = $db->getConnection(); 
        $statement = $connection->prepare($query);
        
        // Executa blindando contra SQL Injection
        $statement->execute(['search' => "%{$search}%"]);
        
        return $statement->fetchAll(PDO::FETCH_CLASS, self::class);
    }

	/**
	 * Método responsável por buscar um contato pelo seu ID
	 * @param integer $id
	 * @return Contact
	 */
	public static function getContact($id)
	{
		$db = new Database('contacts');
		return $db->select("id = {$id}")
				  ->fetchObject(self::class);
	}
}