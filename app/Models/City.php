<?php

namespace App\Models;

use App\Db\Database;
use PDO;

class City
{
	/**
	 * Identificador único da cidade
	 * @var integer
	 */
	public $id;
	/**
	 * Código IBGE da cidade
	 * @var string
	 */
	public $ibge_code;
	/**
	 * Nome da cidade
	 * @var string
	 */
	public $name;
	/**
	 * Identificador do estado
	 * @var integer
	 */
	public $state_id;
	/**
	 * Identificador da cidade
	 * @var integer
	 */
	/**
	 * UF do estado
	 * @var string
	 */
	public $uf;
	/**
	 * Latitude da cidade
	 * @var float
	 */
	public $latitude;
	/**
	 * Longitude da cidade
	 * @var float
	 */
	public $longitude;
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

	public static function getCities($search = null)
	{
		$db = new Database('cities');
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