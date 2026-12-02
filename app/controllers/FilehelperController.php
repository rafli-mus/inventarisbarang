<?php

/**
 * File Helper Controller
 *
 * @category  File Helper
 */

class FilehelperController extends BaseController
{
	/**
	 * Upload A file to the server
	 * @return null
	 */
	function uploadfile()
	{
		if (!user_login_status()) {
			render_error("Silakan login terlebih dahulu", 401);
		}
		if (!empty($this->post->fieldname)) { // Get Upload field name from post request
			$fieldname = $this->post->fieldname;
			if (!empty($this->file_upload_settings[$fieldname])) {
				$upload_settings = $this->file_upload_settings[$fieldname];
				$uploader = new Uploader;
				$upload_data = $uploader->upload($_FILES['file'], $upload_settings);
				if ($upload_data['hasErrors']) {
					$errors = $upload_data['errors'];
					render_error(json_encode($errors));
				}
				if ($upload_data['isComplete']) {
					$arr_files = $upload_data['data']['files'];
					if (!empty($upload_settings['returnfullpath'])) {
						$arr_files = array_map("set_url", $arr_files); // set files with complete url of the website
					}
					$uploaded_files = implode(",", $arr_files);
					echo $uploaded_files;
				}
			} else {
				render_error("No Upload settings found for the request", 404);
			}
		} else {
			render_error("Invalid Post Field Name", 400);
		}
	}

	function removefile()
	{
		if (!user_login_status()) {
			render_error("Silakan login terlebih dahulu", 401);
		}
		if (!empty($this->post->filepath)) {
			// hanya boleh menghapus file di dalam folder uploads/
			$path = (string)$this->post->filepath;
			$pos = stripos($path, 'uploads/');
			$base = realpath(ROOT . 'uploads');
			$target = ($pos !== false) ? realpath(ROOT . substr($path, $pos)) : false;
			if ($base && $target && strpos($target, $base . DIRECTORY_SEPARATOR) === 0 && is_file($target)) {
				echo unlink($target);
			} else {
				echo 0;
			}
		}
	}
}
