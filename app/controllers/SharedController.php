<?php 

/**
 * SharedController Controller
 * @category  Controller / Model
 */
class SharedController extends BaseController{
	
	/**
     * barang_Id_Kategori_option_list Model Action
     * @return array
     */
	function barang_Id_Kategori_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT DISTINCT Id_Kategori AS value , Kategori AS label FROM kategori ORDER BY label ASC";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * barang_Id_Ruangan_option_list Model Action
     * @return array
     */
	function barang_Id_Ruangan_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT Id_Ruangan AS value,Ruangan AS label FROM ruang";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * barang_Id_Kondisi_option_list Model Action
     * @return array
     */
	function barang_Id_Kondisi_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT  DISTINCT Id_Kondisi AS value,Kondisi AS label FROM kondisi";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * user_user_role_id_option_list Model Action
     * @return array
     */
	function user_user_role_id_option_list(){
		$db = $this->GetModel();
		$sqltext = "SELECT role_id AS value, role_name AS label FROM roles";
		$queryparams = null;
		$arr = $db->rawQuery($sqltext, $queryparams);
		return $arr;
	}

	/**
     * user_username_value_exist Model Action
     * @return array
     */
	function user_username_value_exist($val){
		$db = $this->GetModel();
		$db->where("username", $val);
		$exist = $db->has("user");
		return $exist;
	}

	/**
     * user_email_value_exist Model Action
     * @return array
     */
	function user_email_value_exist($val){
		$db = $this->GetModel();
		$db->where("email", $val);
		$exist = $db->has("user");
		return $exist;
	}

	/**
     * getcount_barang Model Action
     * @return Value
     */
	function getcount_barang(){
		$db = $this->GetModel();
		$sqltext = "SELECT COUNT(*) AS num FROM barang";
		$queryparams = null;
		$val = $db->rawQueryValue($sqltext, $queryparams);
		
		if(is_array($val)){
			return $val[0];
		}
		return $val;
	}

	/**
     * getcount_ruang Model Action
     * @return Value
     */
	function getcount_ruang(){
		$db = $this->GetModel();
		$sqltext = "SELECT COUNT(*) AS num FROM ruang";
		$queryparams = null;
		$val = $db->rawQueryValue($sqltext, $queryparams);
		
		if(is_array($val)){
			return $val[0];
		}
		return $val;
	}

	/**
     * getcount_user Model Action
     * @return Value
     */
	function getcount_user(){
		$db = $this->GetModel();
		$sqltext = "SELECT COUNT(*) AS num FROM user";
		$queryparams = null;
		$val = $db->rawQueryValue($sqltext, $queryparams);
		
		if(is_array($val)){
			return $val[0];
		}
		return $val;
	}

	/**
	 * Ringkasan untuk dashboard: total unit & nilai aset (jumlah x harga + PPN)
	 */
	function dashboard_ringkasan(){
		$db = $this->GetModel();
		$row = $db->rawQueryOne("SELECT COUNT(*) AS jenis, COALESCE(SUM(Jumlah_Aset),0) AS unit, COALESCE(SUM(Jumlah_Aset * Nilai_Per_Aset + PPN),0) AS nilai FROM barang");
		return $row ? $row : array('jenis' => 0, 'unit' => 0, 'nilai' => 0);
	}

	/**
	 * Jumlah barang per kondisi
	 */
	function dashboard_per_kondisi(){
		$db = $this->GetModel();
		return $db->rawQuery("SELECT k.Id_Kondisi, k.Kondisi, COUNT(b.Id_Barang) AS jumlah, COALESCE(SUM(b.Jumlah_Aset),0) AS unit FROM kondisi k LEFT JOIN barang b ON b.Id_Kondisi = k.Id_Kondisi GROUP BY k.Id_Kondisi, k.Kondisi HAVING jumlah > 0 ORDER BY jumlah DESC");
	}

	/**
	 * Barang yang paling baru diperoleh
	 */
	function dashboard_terbaru($limit = 5){
		$db = $this->GetModel();
		$limit = max(1, (int)$limit);
		return $db->rawQuery("SELECT b.Id_Barang, b.Nama_Barang, b.Gambar_Barang, b.Tgl_Perolehan, b.Jumlah_Aset, b.Nilai_Per_Aset, b.PPN, r.Ruangan FROM barang b INNER JOIN ruang r ON r.Id_Ruangan = b.Id_Ruangan ORDER BY b.Tgl_Perolehan DESC, b.Id_Barang DESC LIMIT $limit");
	}

	/**
	 * Jumlah barang yang memakai kategori / kondisi / ruang tertentu
	 */
	function count_barang_by($field = null, $value = null){
		if(!in_array($field, array('Id_Kategori', 'Id_Kondisi', 'Id_Ruangan'), true)){
			return 0;
		}
		$db = $this->GetModel();
		$val = $db->rawQueryValue("SELECT COUNT(*) FROM barang WHERE $field = ?", array($value));
		return (int)(is_array($val) ? $val[0] : $val);
	}
}
