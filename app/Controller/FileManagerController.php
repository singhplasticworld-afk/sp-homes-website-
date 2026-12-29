<?php
class FileManagerController extends Controller {

	public function beforeFilter() {
		parent::beforeFilter();

		require APP . 'Vendor' . DS . 'CatalogImage' . DS . 'catayns.php';

	}

	public function index() {
		$this->layout = "ajax";
		if (isset($this->request->query['filter_name'])) {
			$filter_name = rtrim(str_replace(array('../', '..\\', '..', '*'), '', $this->request->query['filter_name']), '/');
		} else {
			$filter_name = null;
		}

		// Make sure we have the correct directory
		if (isset($this->request->query['directory'])) {
			$directory = rtrim(DIR_IMAGE . 'catalog/' . str_replace(array('../', '..\\', '..'), '', $this->request->query['directory']), '/');
		} else {
			$directory = DIR_IMAGE . 'catalog';
		}
		// pr($this->request); die;
		if (isset($this->request->query['page'])) {
			$page = $this->request->query['page'];
		} else {
			$page = 1;
		}

		$data['images'] = array();

		// $this->load->model('tool/image');

		// Get directories
		$directories = glob($directory . '/' . $filter_name . '*', GLOB_ONLYDIR);

		if (!$directories) {
			$directories = array();
		}

		// Get files
		$files = glob($directory . '/' . $filter_name . '*.{jpg,jpeg,png,gif,JPG,JPEG,PNG,GIF,pdf,doc,docx,zip,rar,xlsx,xls,svg}', GLOB_BRACE);

		if (!$files) {
			$files = array();
		}

		// Merge directories and files
		$images = array_merge($directories, $files);

		// Get total number of files and directories
		$image_total = count($images);

		// Split the array based on current page number and max number of items per page of 10
		$images = array_splice($images, ($page - 1) * 16, 16);

		foreach ($images as $image) {
			$name = str_split(basename($image), 14);

			if (is_dir($image)) {
				$url = '';

				if (isset($this->request->query['target'])) {
					$url .= '&target=' . $this->request->query['target'];
				}

				if (isset($this->request->query['thumb'])) {
					$url .= '&thumb=' . $this->request->query['thumb'];
				}

				$data['images'][] = array(
					'thumb' => '',
					'name' => implode(' ', $name),
					'type' => 'directory',
					'path' => utf8_substr($image, utf8_strlen(DIR_IMAGE)),
					'href' => SITE_URL . 'FileManager?index&directory=' . urlencode(utf8_substr($image, utf8_strlen(DIR_IMAGE . 'catalog/'))) . $url,
				);
			} elseif (preg_match("/\.(jpg|jpeg|png|gif|JPG|JPEG|PNG|GIF)$/", $image)) {
				// Find which protocol to use to pass the full image link back
				$server = SITE_URL;
				$data['images'][] = array(
					'thumb' => $this->CropImage(utf8_substr($image, utf8_strlen(DIR_IMAGE)), 100, 100),
					'name' => implode('', $name),
					'type' => 'image',
					'path' => utf8_substr($image, utf8_strlen(DIR_IMAGE)),
					'href' => $server . 'files/' . utf8_substr($image, utf8_strlen(DIR_IMAGE)),
				);
			} elseif (preg_match("/\.(svg)$/", $image)) {
				// Find which protocol to use to pass the full image link back
				$server = SITE_URL;
				$data['images'][] = array(
					'thumb' => $server . 'files/' . utf8_substr($image, utf8_strlen(DIR_IMAGE)),
					'name' => implode('', $name),
					'type' => 'image',
					'path' => utf8_substr($image, utf8_strlen(DIR_IMAGE)),
					'href' => $server . 'files/' . utf8_substr($image, utf8_strlen(DIR_IMAGE)),
				);
			} elseif (preg_match("/\.(pdf|PDF)$/", $image)) {
				// Find which protocol to use to pass the full image link back
				$server = SITE_URL;
				$data['images'][] = array(
					'thumb' => $server . 'files/Pdf_256x256.jpg',
					'name' => implode('', $name),
					'type' => 'image',
					'path' => utf8_substr($image, utf8_strlen(DIR_IMAGE)),
					'href' => $server . 'files/' . utf8_substr($image, utf8_strlen(DIR_IMAGE)),
				);
			} elseif (preg_match("/\.(xlsx|xls)$/", $image)) {
				// Find which protocol to use to pass the full image link back
				$server = SITE_URL;
				$data['images'][] = array(
					'thumb' => $server . 'files/XL-icon.PNG',
					'name' => implode('', $name),
					'type' => 'image',
					'path' => utf8_substr($image, utf8_strlen(DIR_IMAGE)),
					'href' => $server . 'files/' . utf8_substr($image, utf8_strlen(DIR_IMAGE)),
				);
			} elseif (preg_match("/\.(doc|docx)$/", $image)) {
				// Find which protocol to use to pass the full image link back
				$server = SITE_URL;
				$data['images'][] = array(
					'thumb' => $server . 'files/Word_Icon.png',
					'name' => implode('', $name),
					'type' => 'image',
					'path' => utf8_substr($image, utf8_strlen(DIR_IMAGE)),
					'href' => $server . 'files/' . utf8_substr($image, utf8_strlen(DIR_IMAGE)),
				);
			} elseif (preg_match("/\.(zip|rar)$/", $image)) {
				// Find which protocol to use to pass the full image link back
				$server = SITE_URL;
				$data['images'][] = array(
					'thumb' => $server . 'files/zip-icon.png',
					'name' => implode('', $name),
					'type' => 'image',
					'path' => utf8_substr($image, utf8_strlen(DIR_IMAGE)),
					'href' => $server . 'files/' . utf8_substr($image, utf8_strlen(DIR_IMAGE)),
				);
			} 
		}

		$data['heading_title'] = "Image Manager";

		$data['text_no_results'] = "No results!";
		$data['text_confirm'] = "Are you sure?";

		$data['entry_search'] = "Search..";
		$data['entry_folder'] = "Folder Name";

		$data['button_parent'] = "Parent";
		$data['button_refresh'] = "Refresh";
		$data['button_upload'] = "Upload";
		$data['button_folder'] = "New Folder";
		$data['button_delete'] = "Delete";
		$data['button_search'] = "Search";

		if (isset($this->request->query['directory'])) {
			$data['directory'] = urlencode($this->request->query['directory']);
		} else {
			$data['directory'] = '';
		}

		if (isset($this->request->query['filter_name'])) {
			$data['filter_name'] = $this->request->query['filter_name'];
		} else {
			$data['filter_name'] = '';
		}

		// Return the target ID for the file manager to set the value
		if (isset($this->request->query['target'])) {
			$data['target'] = $this->request->query['target'];
		} else {
			$data['target'] = '';
		}

		// Return the thumbnail for the file manager to show a thumbnail
		if (isset($this->request->query['thumb'])) {
			$data['thumb'] = $this->request->query['thumb'];
		} else {
			$data['thumb'] = '';
		}

		// Parent
		$url = '';

		if (isset($this->request->query['directory'])) {
			$pos = strrpos($this->request->query['directory'], '/');

			if ($pos) {
				$url .= '&directory=' . urlencode(substr($this->request->query['directory'], 0, $pos));
			}
		}

		if (isset($this->request->query['target'])) {
			$url .= '&target=' . $this->request->query['target'];
		}

		if (isset($this->request->query['thumb'])) {
			$url .= '&thumb=' . $this->request->query['thumb'];
		}

		$data['parent'] = SITE_URL . "FileManager?index" . $url;

		// Refresh
		$url = "";

		if (isset($this->request->query['directory'])) {
			$url .= '&directory=' . urlencode($this->request->query['directory']);
		}

		if (isset($this->request->query['target'])) {
			$url .= '&target=' . $this->request->query['target'];
		}

		if (isset($this->request->query['thumb'])) {
			$url .= '&thumb=' . $this->request->query['thumb'];
		}

		$data['refresh'] = SITE_URL . "FileManager?index" . $url;

		$url = '';

		if (isset($this->request->query['directory'])) {
			$url .= '&directory=' . urlencode(html_entity_decode($this->request->query['directory'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->query['filter_name'])) {
			$url .= '&filter_name=' . urlencode(html_entity_decode($this->request->query['filter_name'], ENT_QUOTES, 'UTF-8'));
		}

		if (isset($this->request->query['target'])) {
			$url .= '&target=' . $this->request->query['target'];
		}

		if (isset($this->request->query['thumb'])) {
			$url .= '&thumb=' . $this->request->query['thumb'];
		}

		require_once APP . 'Vendor' . DS . 'pagination.php';
		$pagination = new Pagination();
		$pagination->total = $image_total;
		$pagination->page = $page;
		$pagination->limit = 20;
		$pagination->url = SITE_URL . "FileManager?index" . $url . "&page={page}";

		$data['pagination'] = $pagination->render();

		$this->set('data', $data);
		$this->render('file_manager');
	}

	public function upload() {

		$this->layout = "ajax";
		$this->autoRender = false;
		$json = array();
		$folder = '';

		$this->layout = 'admin_default_layout';
		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$json['error'] = "Please Login";
		}

		// Make sure we have the correct directory
		if (isset($this->request->query['directory'])) {
			$directory = rtrim(DIR_IMAGE . 'catalog/' . str_replace(array('../', '..\\', '..'), '', $this->request->query['directory']), '/');
		} else {
			$directory = DIR_IMAGE . 'catalog';
		}

		// Check its a directory
		if (!is_dir($directory)) {
			$json['error'] = 'Warning: Directory does not exist!';
		}

		if (!$json) {
			if (!empty($this->request->params['form']['file']['name']) && is_file($this->request->params['form']['file']['tmp_name'])) {
				// Sanitize the filename
				$filename = basename(html_entity_decode($this->request->params['form']['file']['name'], ENT_QUOTES, 'UTF-8'));

				// Validate the filename length
				if ((utf8_strlen($filename) < 3) || (utf8_strlen($filename) > 255)) {
					$json['error'] = 'Warning: Filename must be a between 3 and 255!';
				}

				// Allowed file extension types
				$allowed = array(
					'jpg', 'jpeg', 'png', 'gif', 'JPG', 'JPEG', 'PNG', 'GIF', 'pdf', 'doc', 'docx', 'zip', 'rar', 'xlsx', 'xls','svg',
				);

				if (!in_array(utf8_strtolower(utf8_substr(strrchr($filename, '.'), 1)), $allowed)) {
					$json['error'] = 'Warning: Incorrect file type!';
				}

				// Allowed file mime types
				/*
	                $allowed = array(
	                    'image/jpeg',
	                    'image/pjpeg',
	                    'image/png',
	                    'image/x-png',
	                    'image/gif'
	                );

	                if (!in_array($this->request->params['form']['file']['type'], $allowed)) {
	                    $json['error'] = 'Warning: Incorrect file type!';
	                }
*/

				// Check to see if any PHP files are trying to be uploaded
				$content = file_get_contents($this->request->params['form']['file']['tmp_name']);

				if (preg_match('/\<\?php/i', $content)) {
					$json['error'] = 'Warning: Incorrect file type!';
				}

				// Return any upload error
				if ($this->request->params['form']['file']['error'] != UPLOAD_ERR_OK) {
					$json['error'] = 'Warning: File could not be uploaded for an unknown reason!' . $this->request->params['form']['file']['error'];
				}
			} else {
				$json['error'] = 'Warning: File could not be uploaded for an unknown reason!';
			}
		}

		if (!$json) {
			move_uploaded_file($this->request->params['form']['file']['tmp_name'], $directory . '/' . $filename);

			$json['success'] = 'Success: Your file has been uploaded!';
		}

		return json_encode($json);
	}

	public function folder() {
		$this->layout = "ajax";
		$this->autoRender = false;
		$json = array();
		$folder = '';
		// Check user has permission

		$this->layout = 'admin_default_layout';
		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$json['error'] = "Please Login";
		}

		// Make sure we have the correct directory
		if (isset($this->request->query['directory'])) {
			$directory = rtrim(DIR_IMAGE . 'catalog/' . str_replace(array('../', '..\\', '..'), '', $this->request->query['directory']), '/');
		} else {
			$directory = DIR_IMAGE . 'catalog';
		}

		// Check its a directory
		if (!is_dir($directory)) {
			$json['error'] = 'Warning: Directory does not exist!';
		}

		if (!$json) {
			// Sanitize the folder name
			$folder = str_replace(array('../', '..\\', '..'), '', basename(html_entity_decode($this->request->data['folder'], ENT_QUOTES, 'UTF-8')));

			// Validate the filename length
			if ((utf8_strlen($folder) < 3) || (utf8_strlen($folder) > 128)) {
				$json['error'] = 'Warning: Folder name must be a between 3 and 255!';
			}

			// Check if directory already exists or not
			if (is_dir($directory . '/' . $folder)) {
				if (empty($folder)) {
					$json['error'] = 'Please enter directory name!';
				} else {
					$json['error'] = 'Warning: A file or directory with the same name already exists!';
				}
			}
		}

		if (!$json) {
			mkdir($directory . '/' . $folder, 0777);

			$json['success'] = 'Success: Directory created!';
		}

		return json_encode($json);
	}

	public function delete() {
		$this->layout = "ajax";
		$this->autoRender = false;
		$json = array();
		$folder = '';

		$this->layout = 'admin_default_layout';
		$Session_data = $this->Session->read('Auth.Admin');

		if (empty($Session_data)) {
			$json['error'] = "Please Login";
		}

		if (isset($this->request->data['path'])) {
			$paths = $this->request->data['path'];
		} else {
			$paths = array();
		}

		// Loop through each path to run validations
		foreach ($paths as $path) {
			$path = rtrim(DIR_IMAGE . str_replace(array('../', '..\\', '..'), '', $path), '/');

			// Check path exsists
			if ($path == DIR_IMAGE . 'catalog') {
				$json['error'] = 'Warning: You can not delete this directory!';

				break;
			}
		}

		if (!$json) {
			// Loop through each path
			foreach ($paths as $path) {
				$path = rtrim(DIR_IMAGE . str_replace(array('../', '..\\', '..'), '', $path), '/');

				// If path is just a file delete it
				if (is_file($path)) {
					unlink($path);

					// If path is a directory beging deleting each file and sub folder
				} elseif (is_dir($path)) {
					$files = array();

					// Make path into an array
					$path = array($path . '*');

					// While the path array is still populated keep looping through
					while (count($path) != 0) {
						$next = array_shift($path);

						foreach (glob($next) as $file) {
							// If directory add to path array
							if (is_dir($file)) {
								$path[] = $file . '/*';
							}

							// Add the file to the files to be deleted array
							$files[] = $file;
						}
					}

					// Reverse sort the file array
					rsort($files);

					foreach ($files as $file) {
						// If file just delete
						if (is_file($file)) {
							unlink($file);

							// If directory use the remove directory function
						} elseif (is_dir($file)) {
							rmdir($file);
						}
					}
				}
			}

			/*$cache_directory = DIR_IMAGE . 'cache';
			exec("rm -rf " . $cache_directory);*/

			$json['success'] = 'Success: Your file or directory has been deleted!';
		}

		return json_encode($json);
	}

	function CropImage($filename, $width, $height) {

		if (!is_file(DIR_IMAGE . $filename)) {
			return false;
		}

		$extension = pathinfo($filename, PATHINFO_EXTENSION);

		$old_image = $filename;
		$new_image = 'cache/' . utf8_substr($filename, 0, utf8_strrpos($filename, '.')) . '-' . $width . 'x' . $height . '.' . $extension;

		if (!is_file(DIR_IMAGE . $new_image) || (filectime(DIR_IMAGE . $old_image) > filectime(DIR_IMAGE . $new_image))) {
			$path = '';

			$directories = explode('/', dirname(str_replace('../', '', $new_image)));

			foreach ($directories as $directory) {
				$path = $path . '/' . $directory;

				if (!is_dir(DIR_IMAGE . $path)) {
					@mkdir(DIR_IMAGE . $path, 0777);
				}
			}

			list($width_orig, $height_orig) = getimagesize(DIR_IMAGE . $old_image);

			if ($width_orig != $width || $height_orig != $height) {
				require_once APP . 'Vendor' . DS . 'image.php';
				$image = new Image(DIR_IMAGE . $old_image);
				$image->resize($width, $height);
				$image->save(DIR_IMAGE . $new_image);
			} else {
				copy(DIR_IMAGE . $old_image, DIR_IMAGE . $new_image);
			}
		}

		return SITE_URL . 'files/' . $new_image;

	}

}