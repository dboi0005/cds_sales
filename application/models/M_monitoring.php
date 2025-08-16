<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_monitoring extends CI_Model
{

	function __construct()
	{

		$this->load->database();

		// Without this code, POST variables from angularjs ajax cant access
		if (isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "application/json") !== false) {
			$_POST = array_merge($_POST, (array) json_decode(trim(file_get_contents('php://input')), true));
		}
	}

	public function Search()
	{
		$name = $this->input->post('name');
		$dateFrom = $this->input->post('dateFrom');
		$dateTo = $this->input->post('dateTo');

		$arrayData = [];
		$queryConditions = [];

		if (!empty($name)) {
			$arrayData[] = '%' . $name . '%';
			$arrayData[] = '%' . $name . '%';
			$queryConditions[] = "(U.FIRSTNAME LIKE ? OR U.LASTNAME LIKE ?)";
		}

		if (!empty($dateFrom) && !empty($dateTo)) {
			$arrayData[] = $dateFrom;
			$arrayData[] = $dateTo;
			$queryConditions[] = "(CD.CREATEDDATETIME BETWEEN ? AND ?)";
		}

		$whereClause = !empty($queryConditions) ? "WHERE " . implode(" AND ", $queryConditions) : "";

		if (empty($name)) {
			$sql = $this->db->query(
				"SELECT U.ID, U.FIRSTNAME, U.LASTNAME, CD.LATITUDE, CD.LONGITUDE, CD.CREATEDDATETIME 
				FROM coordinates CD
				JOIN users U ON CD.USERID = U.ID
				INNER JOIN (
					SELECT USERID, MAX(CREATEDDATETIME) AS MaxDate
					FROM coordinates
					GROUP BY USERID
				) LatestData ON CD.USERID = LatestData.USERID AND CD.CREATEDDATETIME = LatestData.MaxDate
				$whereClause
				ORDER BY CD.CREATEDDATETIME DESC",
				$arrayData
			);
		} else {
			$sql = $this->db->query(
				"SELECT U.ID, U.FIRSTNAME, U.LASTNAME, CD.LATITUDE, CD.LONGITUDE, CD.CREATEDDATETIME 
				FROM coordinates CD
				JOIN users U ON CD.USERID = U.ID
				$whereClause
				ORDER BY CD.CREATEDDATETIME DESC",
				$arrayData
			);
		}

		if ($sql->num_rows() == 0) {
			return array('ERROR' => 'No Data Found');
		}

		return $sql->result();
	}
}
