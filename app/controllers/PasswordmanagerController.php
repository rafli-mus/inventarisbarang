<?php
/**
 * Lupa password / reset password
 */
class PasswordmanagerController extends BaseController{
	function __construct(){
		parent::__construct();
		$this->tablename = "user";
	}

	/* hanya tampilkan link reset di layar saat pengembangan di komputer sendiri */
	protected function is_local_dev(){
		$ip = isset($_SERVER['REMOTE_ADDR']) ? $_SERVER['REMOTE_ADDR'] : '';
		return DEVELOPMENT_MODE && in_array($ip, array('127.0.0.1', '::1'));
	}

	function index(){
		$this->view->page_title = "Lupa Password";
		$this->render_view("passwordmanager/index.php", null, "info_layout.php");
	}

	function postresetlink(){
		$this->view->page_title = "Lupa Password";
		$email = trim((string)(!empty($this->post->email) ? $this->post->email : ''));
		if($email === ''){
			return $this->redirect("passwordmanager");
		}
		$tablename = $this->tablename;
		$db = $this->GetModel();
		$db->where("email", $email);
		$user = $db->getOne($tablename, array('id', 'username'));
		$dev_link = null;
		if(!empty($user)){
			$password_reset_key = password_hash(random_str(), PASSWORD_DEFAULT);
			$db->where("id", $user['id']);
			$db->update($tablename, array(
				"password_reset_key" => hash_value($password_reset_key),
				"password_expire_date" => format_date("+1day"),
			));
			$reset_link = SITE_ADDR . "passwordmanager/updatepassword?key=" . urlencode($password_reset_key);
			$sitename = SITE_NAME;
			$mailbody = file_get_contents(PAGES_DIR . "passwordmanager/password_reset_email_template.html");
			$mailbody = str_ireplace("{{username}}", htmlspecialchars($user['username']), $mailbody);
			$mailbody = str_ireplace("{{link}}", $reset_link, $mailbody);
			$mailbody = str_ireplace("{{sitename}}", $sitename, $mailbody);
			$mailer = new Mailer;
			$sent = false;
			try {
				$sent = ($mailer->send_mail($email, "Reset password - $sitename", $mailbody) == true);
			} catch (\Throwable $e) {
				$sent = false;
			}
			if($this->is_local_dev()){
				// di XAMPP email tidak benar-benar terkirim walau "berhasil", jadi link ditampilkan
				$dev_link = $reset_link;
			}
			elseif(!$sent){
				{
					$this->set_page_error("Email gagal dikirim. Pastikan pengaturan SMTP di config.php sudah benar, atau hubungi admin.");
					return $this->render_view("passwordmanager/index.php", null, "info_layout.php");
				}
			}
		}
		// pesan sama untuk email terdaftar / tidak, agar daftar email pengguna tidak bocor
		$this->render_view("passwordmanager/password_reset_link_sent.php", $dev_link, "info_layout.php");
	}

	function updatepassword(){
		$this->view->page_title = "Buat Password Baru";
		$password_key = get_value("key");
		if(empty($password_key)){
			return $this->redirect("passwordmanager");
		}
		$db = $this->GetModel();
		$tablename = $this->tablename;
		$hashed_key = hash_value($password_key);
		$db->where("password_reset_key", $hashed_key);
		$date_to_expire = $db->getValue($tablename, "password_expire_date");
		if(empty($date_to_expire)){
			return $this->render_view("passwordmanager/password_reset_error.php", "Link reset tidak valid atau sudah pernah dipakai. Silakan minta link baru.", "info_layout.php");
		}
		if(new DateTime($date_to_expire) <= new DateTime()){
			return $this->render_view("passwordmanager/password_reset_error.php", "Link reset sudah kedaluwarsa (lebih dari 1 hari). Silakan minta link baru.", "info_layout.php");
		}
		if(empty($_POST['password'])){
			return $this->render_view("passwordmanager/password_reset_form.php", null, "info_layout.php");
		}
		$password = (string)$_POST["password"];
		$cpassword = isset($_POST["cpassword"]) ? (string)$_POST["cpassword"] : '';
		if(strlen($password) < 6){
			$this->set_page_error("Password minimal 6 karakter.");
			return $this->render_view("passwordmanager/password_reset_form.php", null, "info_layout.php");
		}
		if($password !== $cpassword){
			$this->set_page_error("Konfirmasi password tidak sama.");
			return $this->render_view("passwordmanager/password_reset_form.php", null, "info_layout.php");
		}
		$db->where("password_reset_key", $hashed_key);
		$db->update($tablename, array(
			"password" => password_hash($password, PASSWORD_DEFAULT),
			"password_reset_key" => null,
			"password_expire_date" => format_date("3 months"),
		));
		if($db->getRowCount()){
			$this->render_view("passwordmanager/password_reset_completed.php", null, "info_layout.php");
		}
		else{
			$this->render_view("passwordmanager/password_reset_error.php", null, "info_layout.php");
		}
	}
}
