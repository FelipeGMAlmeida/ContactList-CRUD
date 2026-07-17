<?php

namespace App\Db;

use PDO;
use PDOException;

class Database
{
	private $host = 'db';
	private $dbname = 'contacts-crud';
	private $user = 'admin';
	private $pass = 'secret';

	/**
	 * Nome da tabela a ser manipulada
	 * @var string
	 */
	private $table;
	/**
	 * Instancia de conexão com o banco de dados (PDO)
	 * @var PDO
	 */
	private $connection;

	/**
	 * Define a tabela e instancia a conexão
	 * @param string $table
	 */
	public function __construct($table = null)
	{
		$this->table = $table;
		$this->setConnection();
	}

	/**
	 * Método responsável por retornar a conexão com o banco de dados
	 * @return PDO
	 */
	public function getConnection()
	{
		return $this->connection;
	}

	/**
	 * Método responsável por criar a conexão com o banco de dados
	 */
	private function setConnection()
	{
		try {
			$this->connection = new PDO("mysql:host={$this->host};dbname={$this->dbname}", $this->user, $this->pass);
			$this->connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
		} catch (PDOException $e) {
			die('ERROR: ' . $e->getMessage());
		}
		
	}

	/**
	 * Método responsável por executar queries dentro do banco
	 * @param string $query
	 * @param array $params
	 * @return PDOStatement
	 */
	public function execute($query, $params = [])
	{
		try {
			$statement = $this->connection->prepare($query);
			$statement->execute($params);
			return $statement;
		} catch (PDOException $e) {
			die('ERROR: ' . $e->getMessage());
		}
		
	}

	/**
	 * Método responsável por inserir dados dentro do banco
	 * @param array $values [ field => value ]
	 * @return integer ID inserido
	 */
	public function insert($values)
	{
		$fields = array_keys($values);
		$binds = array_pad([], count($fields), '?');

		$query = 'INSERT INTO ' . $this->table . ' (' . implode(',', $fields) . ') VALUES (' . implode(',', $binds) . ')';

		$this->execute($query, array_values($values));

		return $this->connection->lastInsertId();
	}

	/**
	 * Método responsável por executar uma consulta no banco
	 * @param string $where
	 * @param string $order
	 * @param string $limit
	 * @param string $fields
	 * @param array $params
	 * @return PDOStatement
	 */
	public function select($where = null, $order = null, $limit = null, $fields = '*', $params = [])
	{
		$where = !empty($where) ? 'WHERE ' . $where : '';
		$order = !empty($order) ? 'ORDER BY ' . $order : '';
		$limit = !empty($limit) ? 'LIMIT ' . $limit : '';

		$query = 'SELECT ' . $fields . ' FROM ' . $this->table . ' ' . $where . ' ' . $order . ' ' . $limit;

		return $this->execute($query, $params);
	}

	/**
	 * Método responsável por atualizar dados no banco
	 * @param string $where
	 * @param array $values [ field => value ]
	 * @return boolean
	 */
	public function update($where, $values)
	{
		$fields = array_keys($values);
		$query = 'UPDATE ' . $this->table . ' SET ' . implode('=?, ', $fields) . '=? WHERE ' . $where;
		return $this->execute($query, array_values($values));
	}

	/**
	 * Método responsável por excluir dados no banco
	 * @param string $where
	 * @return boolean
	 */
	public function delete($where)
	{
		$query = 'DELETE FROM ' . $this->table . ' WHERE ' . $where;
		return $this->execute($query);
	}
}