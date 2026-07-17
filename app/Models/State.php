<?php

namespace App\Models;

use App\Db\Database;
use PDO;

class State
{
	/**
	 * Identificador único do estado
	 * @var integer
	 */
	public $id;
	/**
	 * Nome do estado
	 * @var string
	 */
	public $name;
	/**
	 * UF do estado
	 * @var string
	 */
	public $uf;
	/**
     * Data de criação do registro
     * @var string
     */
    public $created_at;

    /**
     * Data da última atualização do registro
     * @var string
     */
    public $updated_at;

	public static function getStates($search = null)
	{
		$db = new Database('states');
		if ($search) {
			return $db->select(
				'name LIKE :search OR uf LIKE :search',
				null,
				null,
				'*',
				['search' => "%{$search}%"]
			)->fetchAll(PDO::FETCH_CLASS, self::class);
		}
		return $db->select()->fetchAll(PDO::FETCH_CLASS, self::class);
	}
}