<?php
class midas_pager_sql extends midas_pager
{
	private int $total_records = 0;

	public function __construct(string $sql, int $records_per_page, int $start = 0, string $theme = '')
	{
		$this->calculateTotalRecords($sql);

		if (class_exists('midas_pager')) {
			parent::__construct($this->total_records, $records_per_page, $start, $theme);
		} else {
			throw new RuntimeException('Parent class midas_pager not found');
		}
	}

	private function calculateTotalRecords(string $sql): void
	{
		$sql = preg_replace('/\s+/m', ' ', trim($sql));

		if (empty($sql)) {
			throw new InvalidArgumentException('SQL query cannot be empty');
		}

		$arr_sqls = explode(' union ', $sql);

		foreach ($arr_sqls as $union_sql) {
			$this->processUnionQuery($union_sql);
		}
	}

	private function processUnionQuery(string $sql): void
	{
		// Remove trailing SQL clauses
		$sql = $this->trimFromEnd($sql, ' having ');
		$sql = $this->trimFromEnd($sql, ' order by ');
		$sql = $this->trimFromEnd($sql, ' limit ');

		if (stripos($sql, ' group by ') !== false) {
			// Handle GROUP BY queries
			$this->handleGroupByQuery($sql);
		} else {
			// Handle regular queries
			$this->handleRegularQuery($sql);
		}
	}

	private function handleRegularQuery(string $sql): void
	{
		$sql = $this->trimFromEnd($sql, ' group by ');
		$pos_from = strpos($sql, ' from ');

		if ($pos_from !== false) {
			$sql = substr($sql, $pos_from);
		}

		$count_query = "SELECT COUNT(*) " . $sql;
		$count_result = db_scalar($count_query);

		if (is_numeric($count_result)) {
			$this->total_records += (int) $count_result;
		}
	}

	private function handleGroupByQuery(string $sql): void
	{
		// Log warning for GROUP BY queries
		error_log("Midas_Pager_Sql: Using GROUP BY in SQL. Consider optimizing for better performance.");

		$result = db_query($sql);
		if ($result && $result instanceof mysqli_result) {
			$this->total_records += mysqli_num_rows($result);
			mysqli_free_result($result);
		}
	}

	private function trimFromEnd(string $sql, string $token): string
	{
		$pos = stripos($sql, $token);
		return ($pos !== false) ? substr($sql, 0, $pos) : $sql;
	}

	// PHP 8.1: Add return type declaration
	public function show_pager(): string
	{
		if (method_exists(parent::class, 'show_pager')) {
			return parent::show_pager();
		}
		return '';
	}
}
?>